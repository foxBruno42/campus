<?php
namespace App\Controllers;
class EmmeMais extends BaseController {
    public function index() {
        $session = session();
        $appName = defined('APP_NAME') ? APP_NAME : 'app';
        return view('universo_emme/emme_mais/index', [
            'titulo'   => 'EMME Mais | Escola Parceira',
            'fantasia' => $session->get($appName . '_fantasia') ?? 'Escola',
        ]);
    }
}
