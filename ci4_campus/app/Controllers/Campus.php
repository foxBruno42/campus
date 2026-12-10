<?php
namespace App\Controllers;
class Campus extends BaseController {
    public function index() {
        return view('campus');
    }

    public function sala_reunioes() {
        return view('campus/sala_reunioes');
    }

    public function laboratorio_solucoes() {
        return view('campus/laboratorio_solucoes');
    }
}