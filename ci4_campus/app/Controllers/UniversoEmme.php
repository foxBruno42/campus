<?php

namespace App\Controllers;

class UniversoEmme extends BaseController
{
    public function index()
    {
        $session        = session();
        $sistemasSessao = (array) ($session->get(APP_NAME . '_sistemas') ?? []);
        $selos          = [];

        if (! empty($sistemasSessao)) {
            $db    = \Config\Database::connect();
            $selos = $db->table('sistemas')
                ->select('id, sis, nome, slug, cor, cor_texto')
                ->whereIn('sis', $sistemasSessao)
                ->where('ativo', 1)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResult();
        }

        return view('universo_emme/index', [
            'titulo'          => 'Universo EMME+',
            'fantasia'        => $session->get(APP_NAME . '_fantasia') ?: 'Escola',
            'sistemas'        => $sistemasSessao,
            'selos'           => $selos,
            'isEvento'        => (int) ($session->get(APP_NAME . '_is_evento') ?? 0),
            'acessouUniverso' => (int) ($session->get(APP_NAME . '_acessou_universo') ?? 0),
        ]);
    }

    public function trilhas(string $slug = '')
    {
        $session        = session();
        $sistemasSessao = (array) ($session->get(APP_NAME . '_sistemas') ?? []);
        $trilhasModel   = new \App\Models\TrilhasModel();

        $selo = $slug !== '' ? $trilhasModel->getSeloPorSlug($slug) : null;

        if (! $selo || ! in_array($selo->sis, $sistemasSessao, true)) {
            return redirect()->to(base_url('universo-emme'));
        }

        $pct          = (array) ($session->get(APP_NAME . '_pct') ?? []);
        $escolaEstuda = (int) ($session->get(APP_NAME . '_escola_estuda') ?? 3);
        $map          = (int) ($session->get(APP_NAME . '_map') ?? 0);

        $trilhas = $trilhasModel->getTrilhasPorSistema((int) $selo->id, $pct);
        $pecas   = $trilhasModel->getPecasPorSistema($selo->sis, $escolaEstuda, $pct);

        $pecasPorTrilha = [];
        foreach ($pecas as $peca) {
            $pecasPorTrilha[$peca->idTrilha][] = $peca;
        }

        $apresentadores = [
            'ANGLO'        => 'DANIEL PERRY',
            'EDITORAS'     => 'LUCIANA FRESCHI',
            'MKTELEVA'     => 'RAPHAEL MANTOVANO',
            'MKTPIAGET'    => 'RAPHAEL MANTOVANO',
            'PH'           => 'ALINE CASTRO',
            'MKTMAXI'      => 'FABRICIO VIEIRA',
            'MKTMACKENZIE' => 'FABRICIO VIEIRA',
            'MKTPITAGORAS' => 'FABRICIO VIEIRA',
            'MKTRC'        => 'FABRICIO VIEIRA',
            'MKTETICO'     => 'LUCIANA FRESCHI',
            'MKTFIBONACCI' => 'LUCIANA FRESCHI',
            'MKTSOMOS'     => 'LUCIANA FRESCHI',
        ];

        return view('universo_emme/trilhas/index', [
            'titulo'             => $selo->nome . ' — Trilhas & conteúdos',
            'fantasia'           => $session->get(APP_NAME . '_fantasia') ?: 'Escola',
            'sistemas'           => $sistemasSessao,
            'selo'               => $selo,
            'trilhas'            => $trilhas,
            'pecasPorTrilha'     => $pecasPorTrilha,
            'map'                => $map,
            'apresentadorPadrao' => $apresentadores[$selo->sis] ?? '',
            'driveUrl'           => 'https://somos.emmedrive.com.br/',
        ]);
    }

    public function kit(int $id)
    {
        $trilhasModel = new \App\Models\TrilhasModel();
        $kit          = $trilhasModel->getKit($id);

        if (! $kit) {
            return redirect()->to(base_url('universo-emme'))
                ->with('error', 'Kit não encontrado ou indisponível.');
        }

        [$sisAtivo, $idEsc] = $this->getContextoSis($this->request->getGet('sis'));

        $trilhasModel->registrarVisualizacaoKit($id, $idEsc);
        $desdob = $trilhasModel->getDesdobramentos($id);

        return view('universo_emme/trilhas/kit', [
            'kit'      => $kit,
            'desdob'   => $desdob,
            'idConj'   => $id,
            'sisAtivo' => $sisAtivo,
            'hostPort' => rtrim(HOSTADMIN, '/') . '/assets/arquivos/portais/',
        ]);
    }

    public function baixarPeca()
    {
        $idPeca = (int) $this->request->getPost('idPeca');
        if ($idPeca <= 0) {
            return redirect()->back()->with('error', 'Peça inválida.');
        }

        $trilhasModel = new \App\Models\TrilhasModel();
        $peca         = $trilhasModel->getPeca($idPeca);

        if (! $peca || empty($peca->peca)) {
            return redirect()->back()->with('error', 'Arquivo não encontrado.');
        }

        [, $idEsc] = $this->getContextoSis($this->request->getPost('sis'));
        $trilhasModel->registrarDownloadPeca($idPeca, $idEsc, (int) ($peca->idConj ?? 0));

        $arquivoUrl = rtrim(HOSTADMIN, '/') . '/assets/arquivos/portais/' . ltrim($peca->peca, '/');
        $ext        = strtolower(pathinfo($peca->peca, PATHINFO_EXTENSION));
        $fileName   = $this->sanitizarNomeArquivo($peca->nome ?: 'peca') . ($ext ? '.' . $ext : '');

        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Expires: 0');

        $ch = curl_init($arquivoUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_FAILONERROR    => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 120,
        ]);
        curl_exec($ch);
        exit;
    }

    public function baixarTudo()
    {
        $idConj = (int) $this->request->getPost('idConj');
        if ($idConj <= 0) {
            return redirect()->back()->with('error', 'Kit inválido.');
        }

        $trilhasModel = new \App\Models\TrilhasModel();
        $kit          = $trilhasModel->getKit($idConj);

        if (! $kit) {
            return redirect()->back()->with('error', 'Kit não encontrado.');
        }

        $desdob = $trilhasModel->getDesdobramentos($idConj);
        if (empty($desdob)) {
            return redirect()->back()->with('error', 'Nenhuma peça disponível para download.');
        }

        [, $idEsc] = $this->getContextoSis($this->request->getPost('sis'));

        $zipName = $this->sanitizarNomeArquivo($kit->nome ?: 'kit_' . $idConj) . '.zip';
        $tmpZip  = tempnam(sys_get_temp_dir(), 'emme_kit_');
        $zip     = new \ZipArchive();

        if ($zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Não foi possível gerar o arquivo ZIP.');
        }

        $hostBase    = rtrim(HOSTADMIN, '/') . '/assets/arquivos/portais/';
        $nomesUsados = [];
        $adicionados = 0;

        foreach ($desdob as $des) {
            if (empty($des->peca)) {
                continue;
            }

            $conteudo = $this->fetchRemoteFile($hostBase . ltrim($des->peca, '/'));
            if ($conteudo === false || $conteudo === '') {
                continue;
            }

            $ext      = strtolower(pathinfo($des->peca, PATHINFO_EXTENSION));
            $nomeBase = $this->sanitizarNomeArquivo($des->nome ?: 'peca_' . $des->id);
            $fileName = $nomeBase . ($ext ? '.' . $ext : '');

            if (isset($nomesUsados[$fileName])) {
                $fileName = $nomeBase . '_' . $des->id . ($ext ? '.' . $ext : '');
            }
            $nomesUsados[$fileName] = true;

            $zip->addFromString($fileName, $conteudo);
            $trilhasModel->registrarDownloadPeca((int) $des->id, $idEsc, $idConj);
            $adicionados++;
        }

        $zip->close();

        if ($adicionados === 0) {
            @unlink($tmpZip);
            return redirect()->back()->with('error', 'Nenhum arquivo pôde ser adicionado ao ZIP.');
        }

        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipName . '"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . filesize($tmpZip));
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Expires: 0');

        readfile($tmpZip);
        @unlink($tmpZip);
        exit;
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

    private function sanitizarNomeArquivo(string $nome): string
    {
        $limpo = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nome);
        $limpo = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $limpo);
        $limpo = trim(preg_replace('/_+/', '_', (string) $limpo), '_');

        return $limpo ?: 'arquivo';
    }

    private function fetchRemoteFile(string $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_FAILONERROR    => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 60,
        ]);
        return curl_exec($ch);
    }
}