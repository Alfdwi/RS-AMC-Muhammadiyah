<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AssetController::index');
$routes->get('assets', 'AssetController::index');
$routes->get('assets/create', 'AssetController::create');
$routes->post('assets/store', 'AssetController::store');
$routes->get('assets/edit/(:num)', 'AssetController::edit/$1');
$routes->post('assets/update/(:num)', 'AssetController::update/$1');
$routes->post('assets/delete/(:num)', 'AssetController::delete/$1');
