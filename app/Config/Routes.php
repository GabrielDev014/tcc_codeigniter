<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/', 'Empresas::index');
$routes->get('empresas', 'Empresas::index');
$routes->get('inserir', 'Empresas::inserir');
$routes->get('importar', 'Empresas::importar');