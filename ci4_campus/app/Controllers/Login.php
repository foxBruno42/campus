<?php
namespace App\Controllers;
use App\Models\LoginModel;
class Login extends BaseController {
    protected LoginModel $loginModel;
    public function __construct() {
        $this->loginModel = new LoginModel();
    }

    public function index() {
        if (session()->get('isLoggedIn')) {
            $sessao = (object) [
                'id'               => session()->get(APP_NAME.'_id'),
                'is_evento'        => session()->get(APP_NAME.'_is_evento'),
                'acessou_universo' => session()->get(APP_NAME.'_acessou_universo'),
            ];
            return $this->redirecionarPosLogin($sessao);
        }
        return view('login');
    }

    public function autenticar(?string $tk = null) {
        $usuario = trim((string) ($this->request->getPost('email') ?? $this->request->getPost('usuario') ?? ''));
        $senha   = (string) ($this->request->getPost('password') ?? $this->request->getPost('senha') ?? '');
        $cnpj    = $this->request->getPost('cnpj');

        if (! $tk && ($usuario === '' || $senha === '')) {
            return redirect()->to(base_url('login'))
                ->withInput()
                ->with('error', 'Informe seu e-mail e senha.');
        }
        // 1) Tenta autenticar pela tabela `escolas`
        $escolas = $this->loginModel->buscarEscolas($tk, $usuario, $senha, $cnpj);
        if (! empty($escolas)) {
            $primeira = $escolas[0];
            // Filtra apenas os registros ativos
            $ativas = array_values(array_filter($escolas, static fn($e) => $e->ativo !== 'N'));
            if (empty($ativas)) {
                $this->logLogin($primeira->usuario, 'FALHA', (int) $primeira->id, 'Escola inativa');
                return redirect()->to(base_url('login'))
                    ->with('error', 'Houve um problema ao logar, favor entre em contato pelo chat abaixo!');
            }
            // Verifica se existem CNPJs diferentes para o mesmo login
            $cnpjsUnicos = array_unique(array_column($ativas, 'cnpj'));
            if (count($cnpjsUnicos) > 1) {
                return view('informaCnpj', [
                    'usuario' => $usuario,
                    'senha'   => $senha,
                ]);
            }
            // Mesmo CNPJ: coleta todos os sistemas (sis) sem duplicar
            $sistemas = array_values(array_unique(array_column($ativas, 'sis')));
            $this->iniciarSessao($ativas[0], false, 1, $sistemas, $ativas);
            $this->logLogin($ativas[0]->usuario, 'SUCESSO', (int) $ativas[0]->id, $tk ? 'Login via token' : 'Login padrão');
            return $this->redirecionarPosLogin($ativas[0]);
        }
        // 2) Se não achou em `escolas`, tenta em `perfis`
        $perfil = $this->loginModel->buscarPerfil($tk, $usuario, $senha);
        if ($perfil) {
            if (isset($perfil->ativo) && $perfil->ativo === 'N') {
                $this->logLogin($perfil->usuario, 'FALHA', (int) $perfil->id, 'Escola inativa (perfil)');
                return redirect()->to(base_url('login'))
                    ->with('error', 'Houve um problema ao logar, favor entre em contato pelo chat abaixo!');
            }
            $this->iniciarSessao($perfil, $perfil->idGestor, $perfil->tipo);
            $this->logLogin($perfil->usuario, 'SUCESSO', (int) $perfil->id, $tk ? 'Login perfil via token' : 'Login perfil');
            return $this->redirecionarPosLogin($perfil);
        }
        // 3) Falha geral
        $this->logLogin($usuario ?: null, 'FALHA', null, $tk ? 'Token inválido' : 'Usuário ou senha inválido');
        return redirect()->to(base_url('login'))
            ->withInput()
            ->with('error', 'Usuário ou senha inválido!');
    }

    private function iniciarSessao(object $esc, $idGestor, $gestor, array $sistemas = [], array $todasContas = []): void {
        if (empty($todasContas)) {
            $todasContas = [$esc];
        }
        if (empty($sistemas) && ! empty($esc->sis)) {
            $sistemas = [$esc->sis];
        }
        // Monta o mapa de contexto isolado por sistema (idEsc + pacotes próprios)
        $contasSis = [];
        foreach ($todasContas as $conta) {
            if (empty($conta->sis)) {
                continue;
            }
            $idEsc  = (int) $conta->id;
            $pacote = $this->loginModel->getPacotesPorEscola($idEsc);

            $contasSis[$conta->sis] = [
                'id'            => $idEsc,
                'cod'           => $conta->cod ?? null,
                'host'          => $conta->host ?? null,
                'escola_estuda' => (int) ($conta->escola_estuda ?? 3),
                'map'           => (int) ($conta->map ?? 0),
                'pct'           => $pacote['pct'],
                'pct_tipo'      => $pacote['tipo'],
            ];
        }

        // Mantém os dados da conta principal no topo da sessão (compatibilidade com Campus/Home)
        $pctPrincipal = $contasSis[$esc->sis]['pct'] ?? [1, 5];

        session()->set([
            'isLoggedIn'                 => true,
            APP_NAME . '_id'             => $esc->id,
            APP_NAME . '_cod'            => $esc->cod,
            APP_NAME . '_sis'            => $esc->sis,
            APP_NAME . '_sistemas'       => $sistemas,
            APP_NAME . '_contas_sis'     => $contasSis,
            APP_NAME . '_pct'            => $pctPrincipal,
            APP_NAME . '_host'           => $esc->host,
            APP_NAME . '_tipo'           => $esc->escFunc,
            APP_NAME . '_fantasia'       => $esc->fantasia ?? '',
            APP_NAME . '_ponto'          => $esc->ponto_mkts,
            APP_NAME . '_ficha'          => $esc->ficha_inicial,
            APP_NAME . '_termo'          => $esc->termo,
            APP_NAME . '_adesao'         => $esc->adesao,
            APP_NAME . '_map'            => $esc->map,
            APP_NAME . '_escola_estuda'  => $esc->escola_estuda,
            APP_NAME . '_primeiroAcesso' => $esc->primeiroAcesso,
            APP_NAME . '_idGestor'       => $idGestor,
            APP_NAME . '_gestor'         => $gestor,
            APP_NAME . '_contratos'      => $esc->contratos,
            APP_NAME . '_is_evento'        => (int) ($esc->is_evento ?? 0),
            APP_NAME . '_acessou_universo' => (int) ($esc->acessou_universo ?? 0),
        ]);
    }


    private function logLogin(?string $usuario, string $status, ?int $idEsc = null, ?string $motivo = null): void {
        $this->loginModel->registrarLogLogin(
            $usuario,
            $status,
            $idEsc,
            $motivo,
            $this->request->getIPAddress(),
            (string) $this->request->getUserAgent()
        );
    }

    public function sair() {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

    private function redirecionarPosLogin(object $esc) {
        $isEvento        = (int) ($esc->is_evento ?? 0);
        $acessouUniverso = (int) ($esc->acessou_universo ?? 0);
        // Usuário novo vindo do evento -> sempre cai no campus
        if ($isEvento === 1) {
            return redirect()->to(base_url('campus'));
        }
        // Usuário antigo no 1º acesso -> vai pro campus e já marca para os próximos caírem no universo
        if ($acessouUniverso === 0) {
            $this->loginModel->marcarAcessoUniverso((int) $esc->id);
            session()->set(APP_NAME . '_acessou_universo', 1);
            return redirect()->to(base_url('campus'));
        }
        // Usuário antigo que já acessou o universo antes -> vai direto pro universo
        return redirect()->to(base_url('universo-emme'));
    }
}
