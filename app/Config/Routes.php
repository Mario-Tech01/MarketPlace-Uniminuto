<?php

use App\Controllers\Home;
use App\Controllers\Usuarios\UsuariosController;
use App\Controllers\Roles\RolesController;
use App\Controllers\Valoraciones\ValoracionesController;
use App\Controllers\ValoracionProducto\ValoracionProductoController;
use App\Controllers\Productos\ProductosController;
use App\Controllers\CategoriasProductos\CategoriasProductosController;
use CodeIgniter\Router\RouteCollection;


//$routes->get('/', 'Home::index');

//$routes->get('/',[Home::class, 'index'], ['as' => 'home']);

$routes->get('/', [ProductosController::class, 'cargarTienda']);


// Rutas para el controlador de usuarios
$routes->get('usuarios', [UsuariosController::class, 'index']);
$routes->get('registro-usuario', [UsuariosController::class, 'registro']);
$routes->post('registro-usuario', [UsuariosController::class, 'crear']);
$routes->get('actualizar-usuario/(:alphanum)', [[UsuariosController::class, 'editar'],'$1']);
$routes->post('actualizar-usuario/(:alphanum)', [[UsuariosController::class, 'actualizar'], '$1']);
$routes->get('eliminar-usuario/(:alphanum)', [[UsuariosController::class, 'eliminar'],'$1']);



// Rutas para el controlador de roles
$routes->get('roles', [RolesController::class, 'index']);
$routes->get('registro-rol', [RolesController::class, 'registro']);
$routes->post('registro-rol', [RolesController::class, 'crear']);
$routes->get('actualizar-rol/(:alphanum)', [[RolesController::class, 'editar'],'$1']);
$routes->post('actualizar-rol/(:alphanum)', [[RolesController::class, 'actualizar'], '$1']);
$routes->get('eliminar-rol/(:alphanum)', [[RolesController::class, 'eliminar'],'$1']);

//Rutas para el controlador de valoraciones

//Rutas para el controlador de valoracion de productos
$routes->get ('valoraciones-productos', [ValoracionProductoController::class, 'valoracionesConProductos']);
$routes->get ('valorar-producto/(:alphanum)', [[ValoracionProductoController::class, 'valorarProducto'], '$1']);
$routes->post('valorar-producto/(:alphanum)', [[ValoracionProductoController::class, 'registrarValoracion'], '$1']);
$routes->get ('actualizar-valoracion-producto/(:alphanum)', [[ValoracionProductoController::class, 'editarValoracionProducto'], '$1']);
$routes->post('actualizar-valoracion-producto/(:alphanum)', [[ValoracionProductoController::class, 'actualizarValoracionProducto'], '$1']);
$routes->get ('eliminar-valoracion-producto/(:alphanum)', [[ValoracionProductoController::class, 'eliminarValoracionProducto'], '$1']);



// Rutas para el controlador de productos
$routes->get ('productos', [ProductosController::class, 'index']);
$routes->get ('registrar-producto', [ProductosController::class, 'nuevoProducto']);
$routes->post('registrar-producto', [ProductosController::class, 'crearNuevoProducto']);
$routes->get ('editar-producto/(:alphanum)', [[ProductosController::class, 'editarProducto'], '$1']);
$routes->post('editar-producto/(:alphanum)', [[ProductosController::class, 'actualizarProducto'], '$1']);
$routes->get ('eliminar-producto/(:alphanum)', [[ProductosController::class, 'eliminarProducto'], '$1']);
$routes->get ('store-view', [ProductosController::class, 'cargarTienda']);

// Rutas para el controlador de categorias
$routes->get ('categorias-productos', [CategoriasProductosController::class, 'index']);
$routes->get ('registrar-categoria-producto', [CategoriasProductosController::class, 'registrarNuevaCategoria']);
$routes->post('registrar-categoria-producto', [CategoriasProductosController::class, 'crearNuevaCategoria']);
$routes->get ('editar-categoria-producto/(:alphanum)', [[CategoriasProductosController::class, 'editarCategoriaProducto'],'$1']);
$routes->post('editar-categoria-producto/(:alphanum)', [[CategoriasProductosController::class, 'actualizarCategoriaProducto'], '$1']);
$routes->get ('eliminar-categoria-producto/(:alphanum)', [[CategoriasProductosController::class, 'eliminarCategoriaProducto'], '$1']);
