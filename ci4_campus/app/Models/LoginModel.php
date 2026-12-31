<?php
namespace App\Models;
use CodeIgniter\Model;
class LoginModel extends Model {
    protected $table = 'escolas';
    public function buscarEscolas(?string $tk = null, ?string $usuario = null, ?string $senha = null, ?string $cnpj = null): array {
        $builder = $this->db->table('escolas')
            ->select('id, cod, sis, cnpj, usuario, fantasia, escFunc, ponto_mkts, map, host, ficha_inicial, termo, adesao, ativo, primeiroAcesso, escola_estuda, contratos, is_evento, acessou_universo')
            ->where('excluido', 0);
        if ($tk) {
            $builder->where('tk', $tk);
        } else {
            $builder->where('usuario', $usuario)
                    ->where('senha', str_replace(' ', '', (string) $senha));
            if (! empty($cnpj)) {
                $cnpjLimpo = preg_replace('/\D/', '', $cnpj);
                $builder->where('cnpj', $cnpjLimpo);
            }
        }
        return $builder->get()->getResult();
    }

    public function buscarPerfil(?string $tk = null, ?string $email = null, ?string $senha = null): ?object {
        $builder = $this->db->table('perfis as p')
            ->select('e.id, e.cod, e.adesao, e.sis, e.map, e.cnpj, e.usuario, e.escFunc, e.fantasia, e.ponto_mkts, e.host, e.ficha_inicial, e.termo, e.ativo, p.tipo, p.id as idGestor, e.primeiroAcesso, e.escola_estuda, e.contratos, e.is_evento, e.acessou_universo')
            ->join('escolas as e', 'e.id = p.idEsc')
            ->where('e.excluido', 0);
        if ($tk) {
            $builder->where('p.tk', $tk);
        } else {
            $builder->where('p.email', $email)
                    ->where('p.senha', $senha);
        }
        return $builder->get()->getRow() ?: null;
    }

    public function registrarLogLogin( ?string $usuario, string $status, ?int $idEsc = null, ?string $motivo = null, ?string $ip = null, ?string $userAgent = null): void {
        $this->db->table('log_login')->insert([
            'idEsc'      => $idEsc,
            'usuario'    => $usuario,
            'ip'         => $ip,
            'user_agent' => $userAgent,
            'status'     => substr($status, 0, 10),
            'motivo'     => $motivo ? substr($motivo, 0, 100) : null,
            'dataHora'   => date('Y-m-d H:i:s'),
        ]);
    }

    public function marcarAcessoUniverso(int $idEsc): void {
        $this->db->table('escolas')
            ->where('id', $idEsc)
            ->update(['acessou_universo' => 1]);
    }

    public function getPacotesPorEscola(int $idEsc): array {
        $hoje = date('Y-m-d');
        $rows = $this->db->table('pacote_escola')
            ->select('idPct, tipo')
            ->where('idEsc', $idEsc)
            ->where('ativo', 1)
            ->where('inicio <=', $hoje)
            ->where('fim >=', $hoje)
            ->orderBy('idPct', 'ASC')
            ->get()
            ->getResult();
        $pctAcesso = [1, 5];
        $tipo      = 'G';
        if (! empty($rows)) {
            foreach ($rows as $p) {
                if ($p->tipo === 'C') {
                    $tipo = 'C';
                }
                $pctAcesso[] = (int) $p->idPct;
            }
        } else {
            $this->db->table('pacote_escola')
                ->where('idEsc', $idEsc)
                ->update(['ativo' => 0]);
            $this->db->table('pacote_escola')->insert([
                'idEsc'  => $idEsc,
                'idPct'  => 1,
                'inicio' => $hoje,
                'fim'    => date('Y-m-d', strtotime('+365 days')),
                'tipo'   => 'P',
                'ativo'  => 1,
            ]);
        }
        return ['pct'=>array_values(array_unique($pctAcesso)),'tipo'=>$tipo];
 }}