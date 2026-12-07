<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */

// Página inicial (login)
$routes->get('/', 'Login::index');

// Área principal (campus)
$routes->get('campus', 'Campus::index');

// Jornada do evento
$routes->get('convite', 'Evento::convite');
$routes->get('sala-espera', 'Evento::sala_espera');
$routes->get('matricula', 'Evento::matricula');