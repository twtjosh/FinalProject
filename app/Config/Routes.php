<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');

$routes->get('register', 'Auth::registerForm');
$routes->post('register', 'Auth::register');
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('posts', 'Posts::index');
$routes->get('posts/create', 'Posts::createForm');
$routes->post('posts/create', 'Posts::create');
$routes->get('posts/(:num)', 'Posts::show/$1');
$routes->post('posts/(:num)/comment', 'Comments::store/$1');

$routes->get('profile', 'Profile::index');
$routes->post('profile', 'Profile::update');
$routes->get('uploads/avatar/(:segment)', 'Uploads::avatar/$1');
$routes->get('uploads/post/(:segment)', 'Uploads::post/$1');

$routes->get('activity', 'Reports::index');
$routes->get('reports', 'Reports::index');
