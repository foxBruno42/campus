<?php

namespace App\Controllers;

use App\Models\MplayModel;
use CodeIgniter\HTTP\ResponseInterface;

class Mplay extends BaseController
{
    public function index()
    {
        $session = session();
        $appName = defined('APP_NAME') ? APP_NAME : 'app';

        $sistema = (string) $session->get($appName . '_sis');
        $pacotes = (array) $session->get($appName . '_pct');

        $model  = new MplayModel();
        $videos = $model->getVideos($sistema, $pacotes);

        // Agrupa os vídeos por categoria já prontos para a view
        $categorias = [];
        foreach ($videos as $vid) {
            $idCateg = (int) $vid->idCateg;
            if (! isset($categorias[$idCateg])) {
                $categorias[$idCateg] = [
                    'id'     => $idCateg,
                    'nome'   => $vid->categ,
                    'videos' => [],
                ];
            }
            $categorias[$idCateg]['videos'][] = $vid;
        }

        return view('universo_emme/mplay/index', [
            'titulo'     => 'MPlay | Escola de Matrículas',
            'fantasia'   => $session->get($appName . '_fantasia') ?? 'Escola',
            'categorias' => array_values($categorias),
            'totalVideos'=> count($videos),
        ]);
    }

    public function registrarView(): ResponseInterface
    {
        $session = session();
        $appName = defined('APP_NAME') ? APP_NAME : 'app';

        $idEscola = (int) $session->get($appName . '_id');
        $idVideo  = (int) $this->request->getPost('id');

        if ($idEscola <= 0 || $idVideo <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['ok' => false, 'msg' => 'Parâmetros inválidos.']);
        }

        $model = new MplayModel();
        $ok    = $model->registrarVisualizacao($idEscola, $idVideo);

        return $this->response->setJSON([
            'ok' => $ok,
        ]);
    }
}