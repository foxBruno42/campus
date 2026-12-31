<?php

namespace App\Models;

use CodeIgniter\Model;

class TrilhasModel extends Model
{
    public function getSeloPorSlug(string $slug)
    {
        return $this->db->table('sistemas')
            ->select('id, sis, nome, slug, cor, cor_texto')
            ->where('slug', $slug)
            ->where('ativo', 1)
            ->get()
            ->getRow();
    }

    public function getTrilhasPorSistema(int $idSis, array $pct = []): array
    {
        $builder = $this->db->table('trilhas as t')
            ->select('t.id, t.trilha, t.video, t.apresentador, t.ordem')
            ->join('trilhas_sis as ts', 'ts.idTrilha = t.id')
            ->where('t.ativo', 1)
            ->where('ts.idSis', $idSis)
            ->whereNotIn('t.id', [17, 18, 19, 20, 21, 33]);

        if (! empty($pct)) {
            $builder->join('trilhas_pct as tp', 'tp.idTrilha = t.id')
                ->whereIn('tp.idPct', $pct);
        }

        return $builder
            ->groupBy('t.id, t.trilha, t.ordem, t.video, t.apresentador')
            ->orderBy('t.ordem', 'ASC')
            ->get()
            ->getResult();
    }

    public function getPecasPorSistema(string $sis, int $escolaEstuda, array $pct = []): array
    {
        $builder = $this->db->table('conjuntos as c')
            ->select('c.id, c.nome, c.tipoEsc, c.capa, c.pct, c.dtIni, c.dtFim, ss.sis, c.idTrilha')
            ->join('trilhas as t', 't.id = c.idTrilha')
            ->join('conj_sis as s', 'c.id = s.idConj')
            ->join('sistemas as ss', 'ss.id = s.idSis')
            ->where('c.ativo', 1)
            ->where('c.dtIni <= GETDATE()', null, false)
            ->where('c.dtFim >= GETDATE()', null, false)
            ->whereIn('c.tipoEsc', [$escolaEstuda, 3])
            ->where('ss.sis', $sis);

        if (! empty($pct)) {
            $builder->whereIn('c.pct', $pct);
        }

        return $builder
            ->groupBy('c.id, c.nome, c.capa, c.pct, c.dtIni, c.dtFim, c.tipoEsc, ss.sis, c.idTrilha')
            ->orderBy('c.dtIni', 'DESC')
            ->orderBy('c.idTrilha', 'ASC')
            ->get()
            ->getResult();
    }

    public function getKit(int $id): ?object {
        $row = $this->db->table('conjuntos AS c')
            ->select('c.*, lb.ico')
            ->join('labels AS lb', 'lb.id = c.idLabel', 'left')
            ->where('c.id', $id)
            ->where('c.ativo', 1)
            ->where('c.dtIni <= GETDATE()', null, false)
            ->where('c.dtFim >= GETDATE()', null, false)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    public function getDesdobramentos(int $idConj): array {
        return $this->db->table('pecas AS p')
            ->select('p.*, t.tag')
            ->join('tags AS t', 'p.idTag = t.id', 'left')
            ->where('p.idConj', $idConj)
            ->where('p.stts', 1)
            ->orderBy('p.id', 'ASC')
            ->get()
            ->getResult();
    }

    public function registrarVisualizacaoKit(int $idConj, int $idEsc): void {
        if ($idConj <= 0 || $idEsc <= 0) {
            return;
        }
        $this->db->table('viewConj')
            ->set('idConj', $idConj)
            ->set('idEsc', $idEsc)
            ->set('dtView', 'GETDATE()', false)
            ->insert();
    }

    public function getPeca(int $idPeca): ?object {
        $row = $this->db->table('pecas')
            ->select('id, idConj, nome, peca')
            ->where('id', $idPeca)
            ->where('stts', 1)
            ->get()
            ->getRow();
        return $row ?: null;
    }

   public function registrarDownloadPeca(int $idPeca, int $idEsc, int $idConj = 0): void {
        if ($idPeca <= 0) {
            return;
        }

        $builder = $this->db->table('downloads')
            ->set('idPeca', $idPeca)
            ->set('idEsc', $idEsc)
            ->set('dtDown', 'GETDATE()', false);

        if ($idConj > 0) {
            $builder->set('idConj', $idConj);
        }
        $builder->insert();
    }
}