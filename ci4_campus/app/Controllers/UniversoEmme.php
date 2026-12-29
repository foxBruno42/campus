<?php
namespace App\Controllers;
class UniversoEmme extends BaseController {
    public function index() {
        $session = session();
        $data = [
            'titulo'          => 'Universo EMME+',
            'fantasia'        => $session->get(APP_NAME . '_fantasia') ?: 'Escola',
            'sistemas'        => $session->get(APP_NAME . '_sistemas') ?? [],
            'isEvento'        => (int) ($session->get(APP_NAME . '_is_evento') ?? 0),
            'acessouUniverso' => (int) ($session->get(APP_NAME . '_acessou_universo') ?? 0),
        ];
        return view('universo_emme/index', $data);
    }
}