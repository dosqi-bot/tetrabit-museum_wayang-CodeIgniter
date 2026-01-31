<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Route for Login
$routes->post('api/login', 'Api\AuthController::login');

$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('admin', 'Home::admin');
$routes->get('profile', 'Home::profile');
$routes->get('koleksi', 'Home::koleksi');
$routes->get('kunjungan', 'Home::kunjungan');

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



// API Routes for Visitor Category
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->get('visitor-categories', 'Api\VisitorCategoryController::index');
    $routes->get('visitor-categories/(:num)', 'Api\VisitorCategoryController::show/$1');
    $routes->post('visitor-categories', 'Api\VisitorCategoryController::create');
    $routes->put('visitor-categories/(:num)', 'Api\VisitorCategoryController::update/$1');
    $routes->delete('visitor-categories/(:num)', 'Api\VisitorCategoryController::delete/$1');
});

// API Routes for Ticket Price
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->get('ticket-prices', 'Api\TicketPriceController::index');
    $routes->get('ticket-prices/(:num)', 'Api\TicketPriceController::show/$1');
    $routes->post('ticket-prices', 'Api\TicketPriceController::create');
    $routes->put('ticket-prices/(:num)', 'Api\TicketPriceController::update/$1');
    $routes->delete('ticket-prices/(:num)', 'Api\TicketPriceController::delete/$1');
});
