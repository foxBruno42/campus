<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */

// Rotas públicas (autenticação)
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login', 'Login::autenticar');
$routes->get('login/logar/(:segment)', 'Login::autenticar/$1');
$routes->get('login/recuperar-senha', 'Login::recuperar_senha');
$routes->get('logout', 'Login::sair');

// Rotas protegidas (exigem sessão ativa)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Área principal (campus)
    $routes->get('campus', 'Campus::index');
    $routes->get('sala-reunioes', 'Campus::sala_reunioes');
    $routes->get('laboratorio-solucoes', 'Campus::laboratorio_solucoes');

    // Jornada do evento
    $routes->get('convite', 'Evento::convite');
    $routes->get('sala-espera', 'Evento::sala_espera');
    $routes->get('matricula', 'Evento::matricula');
});

$routes->group('universo-emme', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'UniversoEmme::index');
    $routes->get('trilhas', 'UniversoEmme::trilhas');
    $routes->get('studio-ia', 'UniversoEmme::studioIa');
    $routes->get('mplay', 'Mplay::index');
    $routes->post('mplay/view', 'Mplay::registrarView');
    $routes->get('emme-mais', 'EmmeMais::index');
});