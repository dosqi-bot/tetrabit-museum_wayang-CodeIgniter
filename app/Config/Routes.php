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

    // Manajemen Jam Operasional
    $routes->get('operational-hours', 'Home::admin_operational_hours');
    $routes->get('operational-hours/edit/(:num)', 'Home::admin_operational_hours_edit/$1');
});


// --- API ENDPOINTS (Logic Backend with JWT) ---
$routes->post('api/login', 'Api\AuthController::login');
$routes->get('api/categories', 'Api\CategoryController::index');
$routes->get('api/collections', 'Api\CollectionController::index');
$routes->get('api/collections/(:num)', 'Api\CollectionController::show/$1');
$routes->get('api/operational-hours', 'Api\OperationalHourController::index');
$routes->get('api/operational-hours/(:num)', 'Api\OperationalHourController::show/$1');
$routes->get('api/ticket-prices', 'Api\TicketPriceController::index');
$routes->get('api/visitor-categories', 'Api\VisitorCategoryController::index');

$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->resource('categories', ['controller' => 'Api\CategoryController', 'except' => 'index,show']);
    $routes->resource('collections', ['controller' => 'Api\CollectionController', 'except' => 'index,show']);
    $routes->post('collections/(:num)', 'Api\CollectionController::update/$1');
    $routes->resource('visitor-categories', ['controller' => 'Api\VisitorCategoryController', 'except' => 'index,show']);
    $routes->resource('ticket-prices', ['controller' => 'Api\TicketPriceController', 'except' => 'index,show']);
    $routes->resource('operational-hours', ['controller' => 'Api\OperationalHourController', 'except' => 'index,show']);
    $routes->resource('admins', ['controller' => 'Api\AdminController']);
});

// --- FOR BACKEND, DON'T EDIT THIS PART --------

// Public route for login
$routes->post('api/login', 'Api\AuthController::login');

// Protected routes with JWT filter
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    // API Routes for Category
    $routes->resource('categories', ['controller' => 'Api\CategoryController']);

    // API Routes for Collection
    $routes->resource('collections', ['controller' => 'Api\CollectionController']);
    $routes->post('collections/(:num)', 'Api\CollectionController::update/$1');

    // API Routes for Visitor Category
    $routes->resource('visitor-categories', ['controller' => 'Api\VisitorCategoryController']);

    // API Routes for Ticket Price
    $routes->resource('ticket-prices', ['controller' => 'Api\TicketPriceController']);

    // API Routes for Operational Hour
    $routes->resource('operational-hours', ['controller' => 'Api\OperationalHourController']);

    // API Routes for Admin
    $routes->resource('admins', ['controller' => 'Api\AdminController']);
});
