<?php

namespace App\Models;

use CodeIgniter\Model;

class MplayModel extends Model
{
    protected $table = 'videos';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    /**
     * Retorna os vídeos ativos filtrados pelo sistema e, opcionalmente, pelos pacotes da sessão.
     */
    public function getVideos(string $sistema, array $pacotes = []): array
    {
        $builder = $this->db->table('videos v')
            ->select('v.id, v.idCateg, v.titulo, v.tipo, v.video, v.capa, v.dtVideo, v.dstq, ctg.categ')
            ->join('videosCateg ctg', 'v.idCateg = ctg.id')
            ->join('videosSis ps', 'ps.idVid = v.id')
            ->join('sistemas s', 's.id = ps.idSis')
            ->where('s.sis', $sistema)
            ->where('v.ativo', 1)
            ->groupBy('v.id, v.idCateg, v.titulo, v.tipo, v.video, v.capa, v.dstq, v.dtVideo, ctg.categ')
            ->orderBy('ctg.categ', 'ASC')
            ->orderBy('v.dstq', 'DESC')
            ->orderBy('v.dtVideo', 'DESC');

        if (! empty($pacotes)) {
            $builder->join('videosPct pct', 'v.id = pct.idVid')
                    ->whereIn('pct.idPct', $pacotes);
        }

        return $builder->get()->getResult();
    }

    /**
     * Registra a visualização do vídeo na tabela viewMplay.
     */
    public function registrarVisualizacao(int $idEscola, int $idVideo): bool
    {
        return (bool) $this->db->table('viewMplay')->insert([
            'idEsc' => $idEscola,
            'idVid' => $idVideo,
        ]);
    }
}