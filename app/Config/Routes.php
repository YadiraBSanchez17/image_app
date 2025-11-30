<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultController('Auth');
$routes->setDefaultMethod('login');

// Página de inicio → login
$routes->get('/', 'Auth::login');

// Auth
$routes->get('/', 'Auth::login');

$routes->get('login', 'Auth::login');
$routes->post('auth/doLogin', 'Auth::doLogin');

$routes->get('register', 'Auth::register');
$routes->post('auth/store', 'Auth::store');

$routes->get('logout', 'Auth::logout');

// Gallery
$routes->get('gallery', 'Gallery::index');
$routes->post('gallery/upload', 'Gallery::upload');
$routes->get('gallery/delete/(:num)', 'Gallery::delete/$1');

// Admin (panel)
$routes->get('admin/users', 'Admin::users');
$routes->get('admin/user/(:num)', 'Admin::viewUser/$1');
$routes->post('admin/user/delete/(:num)', 'Admin::deleteUser/$1'); // POST para eliminar usuario
$routes->get('admin/images', 'Admin::images');
$routes->post('admin/deleteUser/(:num)', 'Admin::deleteUser/$1');
$routes->post('admin/deleteImage/(:num)', 'Admin::deleteImage/$1');
