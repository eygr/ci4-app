<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(true); // harus true agar Auto Routing Improved aktif
// $routes->setAutoRouteLegacy(true);
$routes->get('/', 'Pages::index');


$routes->get('komik', 'Komik::index');
$routes->get('komik/create', 'Komik::create');
$routes->get('komik/edit/(:segment)', 'Komik::edit/$1');
$routes->post('komik/save', 'Komik::save');
$routes->delete('komik/(:num)', 'Komik::delete/$1');
$routes->get('komik/(:any)', 'Komik::detail/$1');
// $routes->get('/Komik/(:segment)', 'Komik::detail/$1');

