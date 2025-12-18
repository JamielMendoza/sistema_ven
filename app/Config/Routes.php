<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// RUTAS DE AUTENTICACIÓN (LOGIN)
// --------------------------------------------------------------------
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::doLogin');
$routes->get('logout', 'AuthController::logout'); 


// --------------------------------------------------------------------
// DASHBOARD (INICIO)
// --------------------------------------------------------------------
$routes->get('dashboard', 'DashboardController::index');


// --------------------------------------------------------------------
// VENTAS
// --------------------------------------------------------------------
$routes->group('ventas', function($routes) {
    $routes->get('/', 'VentasController::index');           // Redirige al listado
    $routes->get('listado', 'VentasController::listado');   // Tabla de historial
    $routes->get('crear', 'VentasController::crear');       // Formulario de nueva venta
    $routes->post('guardar', 'VentasController::guardar');  // Procesar guardado
    $routes->get('detalle/(:num)', 'VentasController::detalle/$1'); // Ver detalle
});


// --------------------------------------------------------------------
// CLIENTES
// --------------------------------------------------------------------
$routes->group('clientes', function($routes) {
    $routes->get('/', 'ClientesController::index');
    $routes->get('crear', 'ClientesController::crear');
    $routes->post('guardar', 'ClientesController::guardar');
    $routes->get('editar/(:num)', 'ClientesController::editar/$1');
    $routes->post('actualizar/(:num)', 'ClientesController::actualizar/$1');
    $routes->get('eliminar/(:num)', 'ClientesController::eliminar/$1');
});


// --------------------------------------------------------------------
// PRODUCTOS
// --------------------------------------------------------------------
$routes->group('productos', function($routes) {
    $routes->get('/', 'ProductosController::index');
    $routes->get('crear', 'ProductosController::crear');
    $routes->post('guardar', 'ProductosController::guardar'); // Esta línea ahora conecta con el método guardar()
    $routes->get('editar/(:num)', 'ProductosController::editar/$1');
    $routes->post('actualizar/(:num)', 'ProductosController::actualizar/$1');
    $routes->get('eliminar/(:num)', 'ProductosController::eliminar/$1');
});


// --------------------------------------------------------------------
// USUARIOS
// --------------------------------------------------------------------
$routes->group('usuarios', function($routes) {
    $routes->get('/', 'UsuariosController::index');
    $routes->get('crear', 'UsuariosController::crear');
    $routes->post('guardar', 'UsuariosController::guardar');
    $routes->get('editar/(:num)', 'UsuariosController::editar/$1');
    $routes->post('actualizar/(:num)', 'UsuariosController::actualizar/$1');
    $routes->get('eliminar/(:num)', 'UsuariosController::eliminar/$1');
});


// --------------------------------------------------------------------
// REPORTES
// --------------------------------------------------------------------
$routes->group('reportes', function($routes) {
    $routes->get('/', 'ReportesController::index');
    $routes->get('pdf', 'ReportesController::ventasPDF');
    $routes->get('excel', 'ReportesController::ventasExcel');
    $routes->get('csv', 'ReportesController::ventasCSV');
    $routes->get('html', 'ReportesController::ventasHTML');
});