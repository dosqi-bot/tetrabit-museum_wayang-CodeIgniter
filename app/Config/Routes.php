<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. PUBLIC VIEWS (Halaman Pengunjung) ---
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('koleksi', 'Home::koleksi');
$routes->get('kunjungan', 'Home::kunjungan');
$routes->get('profile', 'Home::profile');

// --- 2. ADMIN VIEWS (Halaman Manajemen Dashboard) ---
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Home::admin'); // Dashboard utama

    // Manajemen Kategori
    $routes->get('categories', 'Home::admin_categories');
    $routes->get('categories/create', 'Home::admin_categories_create');
    $routes->get('categories/edit/(:num)', 'Home::admin_categories_edit/$1');

    // Manajemen Koleksi
    $routes->get('collections', 'Home::admin_collections');
    $routes->get('collections/create', 'Home::admin_collections_create');
    $routes->get('collections/edit/(:num)', 'Home::admin_collections_edit/$1');

    // Manajemen Harga Tiket
    $routes->get('ticket-prices', 'Home::admin_ticket_prices');
    $routes->get('ticket-prices/create', 'Home::admin_ticket_prices_create');
    $routes->get('ticket-prices/edit/(:num)', 'Home::admin_ticket_prices_edit/$1');

    // Manajemen Kategori Pengunjung
    $routes->get('visitor-categories', 'Home::admin_visitor_categories');
    $routes->get('visitor-categories/create', 'Home::admin_visitor_categories_create');
    $routes->get('visitor-categories/edit/(:num)', 'Home::admin_visitor_categories_edit/$1');
});

// --- 3. API ENDPOINTS (Logic Backend dengan JWT) ---
$routes->post('api/login', 'Api\AuthController::login');

$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    // API Kategori
    $routes->get('categories', 'Api\CategoryController::index');
    $routes->get('categories/(:num)', 'Api\CategoryController::show/$1');
    $routes->post('categories', 'Api\CategoryController::create');
    $routes->put('categories/(:num)', 'Api\CategoryController::update/$1');
    $routes->delete('categories/(:num)', 'Api\CategoryController::delete/$1');

    // API Koleksi
    $routes->resource('collections', ['controller' => 'Api\CollectionController']);

    // API Kategori Pengunjung
    $routes->resource('visitor-categories', ['controller' => 'Api\VisitorCategoryController']);

    // API Harga Tiket
    $routes->resource('ticket-prices', ['controller' => 'Api\TicketPriceController']);
});
