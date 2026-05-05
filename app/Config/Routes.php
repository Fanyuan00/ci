<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

// LOGIN ROUTE (no filter)
$routes->group('',['filter' => 'AuthAdmin'], function($routes){

$routes->get('home', 'Home::index');

$routes->get('item', 'Item::index');
$routes->get('item/index', 'Item::index');
$routes->get('item/add', 'Item::add');
$routes->post('item/add', 'Item::add');

//$routes->get('item/test', 'Item::test');
//$routes->get('item/view', 'Item::view');
$routes->get('item/edit', 'Item::edit');
$routes->get('item/delete', 'Item::delete');
$routes->get('item/view/(:num)', 'Item::view/$1');
$routes->get('item/edit/(:num)', 'Item::edit/$1');
$routes->post('item/edit/(:num)', 'Item::edit/$1');
$routes->get('item/delete/(:num)', 'Item::delete/$1');
$routes->post('item/delete/(:num)', 'Item::delete/$1');

});

// The login page should NOT be protected by filter.
$routes->get('admin/login', 'Admin::login');
$routes->post('admin/login', 'Admin::login');



