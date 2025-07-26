<?php

use App\Controllers\Categorias;
use App\Controllers\Valoraciones\ValoracionesController;
use App\Database\Migrations\Productos;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('categorias', [Categorias::class, 'index']);
$routes->get('productos', [Productos::class, 'index']);
$routes->get('valoraciones', [ValoracionesController::class, 'index']);