<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Route for Login
$routes->post('api/login', 'Api\AuthController::login');

// API Routes for Category
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->get('categories', 'Api\CategoryController::index');
    $routes->get('categories/(:num)', 'Api\CategoryController::show/$1');
    $routes->post('categories', 'Api\CategoryController::create');
    $routes->put('categories/(:num)', 'Api\CategoryController::update/$1');
    $routes->delete('categories/(:num)', 'Api\CategoryController::delete/$1');
});

// API Routes for Collection
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->get('collections', 'Api\CollectionController::index');
    $routes->get('collections/(:num)', 'Api\CollectionController::show/$1');
    $routes->post('collections', 'Api\CollectionController::create');
    $routes->put('collections/(:num)', 'Api\CollectionController::update/$1');
    $routes->delete('collections/(:num)', 'Api\CollectionController::delete/$1');
});

// Menampilkan Halaman Login (Tampilan)
$routes->get('login', 'Home::login');
$routes->get('admin', 'Home::admin');
$routes->get('profile', 'Home::profile');
$routes->get('koleksi', 'Home::koleksi');
$routes->get('kunjungan', 'Home::kunjungan');
