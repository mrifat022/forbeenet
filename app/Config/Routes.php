<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

$routes->get('/', 'LandingPage::index');
$routes->get('Login', 'auth::login');
$routes->get('Dashboard', 'dashboard::index');

// Pengeluaran
$routes->get('pengeluaran/create', 'Pengeluaran::create');
$routes->post('pengeluaran/save', 'Pengeluaran::save');
$routes->get('pengeluaran/edit/(:any)', 'Pengeluaran::edit/$1');
$routes->put('pengeluaran/(:any)', 'Pengeluaran::update/$1');
$routes->delete('pengeluaran/delete', 'Pengeluaran::delete');

// Pelanggan
$routes->get('pelanggan/create', 'Pelanggan::create');
$routes->post('pelanggan/save', 'Pelanggan::save');
$routes->get('pelanggan/find/(:num)', 'Pelanggan::find/$1');
$routes->get('pelanggan/getDetail/(:num)', 'Pelanggan::getDetail/$1');
$routes->get('pelanggan/getPPPoESecrets/(:num)', 'Pelanggan::getPPPoESecrets/$1');
$routes->get('pelanggan/edit/(:any)', 'Pelanggan::edit/$1');
$routes->put('pelanggan/(:any)', 'Pelanggan::update/$1');
$routes->delete('pelanggan/delete', 'Pelanggan::delete');

// Pelanggan
$routes->get('paket/create', 'Paket::create');
$routes->post('paket/save', 'Paket::save');
$routes->get('paket/edit/(:any)', 'Paket::edit/$1');
$routes->put('paket/(:any)', 'Paket::update/$1');
$routes->delete('paket/delete', 'Paket::delete');

// Pemasukan
$routes->get('pemasukan/create', 'Pemasukan::create');
$routes->get('pemasukan/createHutang', 'Pemasukan::createHutang');
$routes->post('pemasukan/save', 'Pemasukan::save');
$routes->get('pemasukan/edit/(:any)', 'Pemasukan::edit/$1');
$routes->get('pemasukan/editHutang/(:any)', 'Pemasukan::editHutang/$1');
$routes->put('pemasukan/(:any)', 'Pemasukan::update/$1');
$routes->delete('pemasukan/delete', 'Pemasukan::delete');
$routes->post('pemasukan/updateStatus', 'Pemasukan::updateStatus');
$routes->post('pemasukan/find/(:num)', 'Pemasukan::find/$1');

// Mikrotik
$routes->get('mikrotik', 'Mikrotik::index');
$routes->get('detail/(:num)', 'Mikrotik::detail/$1');
$routes->post('mikrotik/save', 'Mikrotik::save');
$routes->get('mikrotik/find/(:num)', 'Mikrotik::find/$1');
$routes->post('mikrotik/update/(:num)', 'Mikrotik::update/$1');
$routes->post('mikrotik/delete', 'Mikrotik::delete');
$routes->post('mikrotik/testConnection', 'Mikrotik::testConnection');
$routes->get('mikrotik/getServerInfo/(:num)', 'Mikrotik::getServerInfo/$1');

// API
$routes->resource('api/home', ['controller' => 'Api\Home']);
$routes->get('api/home/(:segment)', 'Api\Home::show/$1');
$routes->setAutoRoute(true);


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
