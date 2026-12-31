<?php

namespace App\Controllers;

use App\Models\PersonalizacaoModel;

class Personalizacao extends BaseController
{
    private const LOGO_BASE_URL = 'https://dashboard.portalemme.com.br/assets/logos_person/';

    public function peca(int $idPeca)
    {
        $model = new PersonalizacaoModel();
        $peca  = $model->getPeca($idPeca);

        if (! $peca || empty($peca->peca)) {
            return redirect()->to(base_url('universo-emme'))
                ->with('error', 'Peça não encontrada ou indisponível para personalização.');
        }

        [$sisAtivo, $idEsc] = $this->getContextoSis($this->request->getGet('sis'));

        $logosEscola = $model->getLogosEscola($idEsc);

        $logoClaro  = ! empty($logosEscola->claro)  ? self::LOGO_BASE_URL . ltrim($logosEscola->claro, '/')  : null;
        $logoEscuro = ! empty($logosEscola->escuro) ? self::LOGO_BASE_URL . ltrim($logosEscola->escuro, '/') : null;

        // Logos do sistema de ensino
        $logoSisClaro  = $sisAtivo !== '' ? self::LOGO_BASE_URL . $sisAtivo . 'L.png' : null;
        $logoSisEscuro = $sisAtivo !== '' ? self::LOGO_BASE_URL . $sisAtivo . 'D.png' : null;

        return view('universo_emme/personalizacao/index', [
            'titulo'        => 'Personalizar — ' . ($peca->nome ?? 'Peça'),
            'peca'          => $peca,
            'pecaUrl'       => rtrim(HOSTADMIN, '/') . '/assets/arquivos/portais/' . ltrim($peca->peca, '/'),
            'sisAtivo'      => $sisAtivo,
            'idEsc'         => $idEsc,
            'logoClaro'     => $logoClaro,
            'logoEscuro'    => $logoEscuro,
            'logoSisClaro'  => $logoSisClaro,
            'logoSisEscuro' => $logoSisEscuro,
        ]);
    }

    public function salvar()
    {
        $idPeca = (int) $this->request->getPost('idPeca');
        $nome   = trim((string) $this->request->getPost('nome'));
        $file   = $this->request->getFile('arquivo');

        if ($idPeca <= 0 || $nome === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'  => false,
                'msg' => 'Informe um nome para identificar a peça.',
            ]);
        }

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'  => false,
                'msg' => 'Arquivo da arte não recebido ou inválido.',
            ]);
        }

        [$sisAtivo, $idEsc] = $this->getContextoSis($this->request->getPost('sis'));

        $ext      = strtolower($file->getClientExtension() ?: 'jpg');
        $allowed  = ['jpg', 'jpeg', 'png'];
        if (! in_array($ext, $allowed, true)) {
            $ext = 'jpg';
        }

        $fileName = $idEsc . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        $dir      = FCPATH . 'assets/img/personalizacao/';

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file->move($dir, $fileName);

        $model = new PersonalizacaoModel();
        $salvo = $model->salvarPersonalizado($idEsc, $idPeca, $nome, $fileName);

        if (! $salvo) {
            @unlink($dir . $fileName);
            return $this->response->setStatusCode(500)->setJSON([
                'ok'  => false,
                'msg' => 'Não foi possível registrar a personalização no banco.',
            ]);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'msg'     => 'Personalização salva com sucesso!',
            'arquivo' => $fileName,
            'url'     => base_url('assets/img/personalizacao/' . $fileName),
        ]);
    }

    private function getContextoSis(?string $sisParam): array
    {
        $session   = session();
        $contasSis = (array) ($session->get(APP_NAME . '_contas_sis') ?? []);
        $sisAtivo  = $sisParam ?: ($session->get(APP_NAME . '_sis') ?? '');
        $contexto  = $contasSis[$sisAtivo] ?? null;
        $idEsc     = (int) ($contexto['id'] ?? $session->get(APP_NAME . '_id') ?? 0);

        return [$sisAtivo, $idEsc];
    }

    public function proxyImg()
    {
        $encoded = trim((string) $this->request->getGet('u'));
        if ($encoded === '') {
            return $this->response->setStatusCode(400)->setBody('URL vazia');
        }

        // Decodifica Base64 URL-safe
        $url = base64_decode(strtr($encoded, '-_', '+/'), true);
        if ($url === false || $url === '') {
            return $this->response->setStatusCode(400)->setBody('URL inválida');
        }

        $hostAdmin = parse_url(HOSTADMIN, PHP_URL_HOST);
        $allowed   = array_filter([
            $hostAdmin,
            'somos.emmedrive.com.br',
            'dashboard.portalemme.com.br',
            'www.portalemme.com.br',
        ]);

        $host = parse_url($url, PHP_URL_HOST);
        if (! $host || ! in_array(strtolower($host), array_map('strtolower', $allowed), true)) {
            return $this->response->setStatusCode(403)->setBody('Host bloqueado pelo proxy');
        }

        $ctx = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => 15,
                'ignore_errors' => true,
                'header'        => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n"
                                 . "Referer: " . base_url() . "\r\n",
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);

        $bin = @file_get_contents($url, false, $ctx);
        if ($bin === false || $bin === '') {
            return $this->response->setStatusCode(404)->setBody('Falha ao baixar imagem');
        }

        $ext  = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'png'   => 'image/png',
            'webp'  => 'image/webp',
            'gif'   => 'image/gif',
            default => 'image/jpeg',
        };

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody($bin);
    }
}