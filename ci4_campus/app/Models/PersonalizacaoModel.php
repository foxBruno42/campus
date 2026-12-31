<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalizacaoModel extends Model
{
    public function getPeca(int $idPeca): ?object
    {
        $row = $this->db->table('pecas')
            ->select('id, idConj, nome, peca')
            ->where('id', $idPeca)
            ->where('stts', 1)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    public function getLogosEscola(int $idEsc): ?object
    {
        $row = $this->db->table('escolas')
            ->select('claro, escuro')
            ->where('id', $idEsc)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    public function salvarPersonalizado(int $idEsc, int $idPeca, string $nome, string $arquivo): bool
    {
        return $this->db->table('personalizados')
            ->set('idEsc', $idEsc)
            ->set('idPeca', $idPeca)
            ->set('nome', $nome)
            ->set('arq', $arquivo)
            ->set('dtCad', 'GETDATE()', false)
            ->insert();
    }
}
