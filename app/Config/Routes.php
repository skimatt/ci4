<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Rute Otentikasi
$routes->get('login', 'AuthController::index');
$routes->post('login/process', 'AuthController::processLogin');
$routes->get('logout', 'AuthController::logout');

// Rute Dashboard
$routes->get('dashboard', 'DashboardController::index');

// Landing page default dialihkan ke halaman login
$routes->get('/', 'AuthController::index');

// Rute Users
// Rute Users
$routes->get('users', 'UserController::index');
$routes->get('users/create', 'UserController::create');
$routes->post('users/store', 'UserController::store');

// Ganti (:segment) menjadi (:any)
$routes->get('users/edit/(:any)', 'UserController::edit/$1');
$routes->post('users/update/(:any)', 'UserController::update/$1');
$routes->get('users/delete/(:any)', 'UserController::delete/$1');

$routes->get('produk', 'ProdukController::index');
$routes->get('produk/create', 'ProdukController::create');
$routes->post('produk/store', 'ProdukController::store');
$routes->get('produk/edit/(:segment)', 'ProdukController::edit/$1');
$routes->post('produk/update/(:segment)', 'ProdukController::update/$1');
$routes->get('produk/delete/(:segment)', 'ProdukController::delete/$1');

// Rute Transaksi
$routes->get('transaksi', 'TransaksiController::index');
$routes->get('transaksi/create', 'TransaksiController::create');
$routes->post('transaksi/store', 'TransaksiController::store');
$routes->get('transaksi/detail/(:any)', 'TransaksiController::show/$1');
$routes->get('transaksi/delete/(:any)', 'TransaksiController::delete/$1');

// Rute Statistik
$routes->get('statistik', 'StatistikController::index');
$routes->get('statistik/pdf', 'StatistikController::generatePdf');