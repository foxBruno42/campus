<?php
namespace App\Controllers;
class Evento extends BaseController{
    public function convite() {
        return view('evento/convite');
    }

    public function sala_espera() {
        return view('evento/sala_espera');
    }

    public function matricula() {
        return view('evento/matricula');
    }
}