<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'LoginController::index', ['as' => 'login.page']);
$routes->post('login/sendAdmin', 'LoginController::sendAdmin', ['as' => 'login.sendAdmin']);
$routes->get('logout', 'LoginController::logout', ["as" => "Logout"]);
$routes->get('dashboard', 'DashboardController::index', ["filter" =>"authGuard", "as" => "dashboard.page"]);
$routes->get('view-products', 'DashboardController::viewProducts', ["as" => "view.products"]);
$routes->post('products/add', 'DashboardController::sendProducts', ['as' => 'products.add']);
$routes->get('products/(:num)', 'DashboardController::read/$1', ['as' => 'product.read']);
$routes->post('products/update/(:num)', 'DashboardController::updateProduct/$1', ['as' => 'product.update']);
$routes->get('products/delete/(:num)', 'DashboardController::deleteProduct/$1', ['as' => 'product.delete']);