<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('contact/store', 'Home::storeMessage');

// Rute Publik Admin (Login)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('login', 'AuthController::index');
    $routes->post('login/process', 'AuthController::process');
    $routes->get('logout', 'AuthController::logout');
});

// Rute Terproteksi Filter Auth (Akses harus Login)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Manajemen Portofolio
    $routes->get('portfolio', 'PortfolioController::index');
    $routes->get('portfolio/create', 'PortfolioController::create');
    $routes->post('portfolio/store', 'PortfolioController::store');
    $routes->get('portfolio/edit/(:num)', 'PortfolioController::edit/$1');
    $routes->post('portfolio/update/(:num)', 'PortfolioController::update/$1');
    $routes->get('portfolio/delete/(:num)', 'PortfolioController::delete/$1');

    $routes->get('message', 'MessageController::index');
    $routes->get('message/read/(:num)', 'MessageController::read/$1');
    $routes->get('message/delete/(:num)', 'MessageController::delete/$1');

    $routes->get('service', 'ServiceController::index');
    $routes->get('service/create', 'ServiceController::create');
    $routes->post('service/store', 'ServiceController::store');
    $routes->get('service/edit/(:num)', 'ServiceController::edit/$1');
    $routes->post('service/update/(:num)', 'ServiceController::update/$1');
    $routes->get('service/delete/(:num)', 'ServiceController::delete/$1');

    $routes->get('setting', 'SettingController::index');
    $routes->post('setting/update', 'SettingController::update');
});

$routes->group('api', function ($routes) {
    // Route Portofolio
    $routes->get('portfolios', 'Api\PortfolioController::index');
    $routes->get('portfolios/(:segment)', 'Api\PortfolioController::show/$1');

    // Route Layanan
    $routes->get('services', 'Api\ServiceController::index');
});
