<?php

use App\Controllers\Pages;
use CodeIgniter\Router\RouteCollection;
use App\Controllers\News;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('news', [News::class, 'index']);
$routes->get('news/new', [News::class, 'new']); // Add this line
$routes->post('news', [News::class, 'create']); // Add this line
$routes->get('news/(:segment)', [News::class, 'show']);



$routes->get('test', function () {
    return 'This is a test route';
});





$routes->group('api', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('dashboard/summary', 'DashboardController::summary');
    $routes->get('dashboard/recent-orders', 'DashboardController::recentOrders');
    $routes->get('dashboard/top-products', 'DashboardController::topProducts');
    $routes->get('dashboard/sales-chart', 'DashboardController::salesChart');

    $routes->get('dashboard/users', 'DashboardController::users');

    $routes->resource('users', ['controller' => 'UserController', 'placeholder' => '(:num)', 'except' => 'new,edit']);
    $routes->options('users', 'UserController::index');
    $routes->options('users/(:num)', 'UserController::show/$1');
    // $routes->get('products', 'ProductController::index');

    $routes->resource('products', ['controller' => 'ProductController']);
    $routes->options('products', 'ProductController::index');
    $routes->options('products/(:num)', 'ProductController::show/$1');


    $routes->resource('student', ['controller' => 'Student']);
    $routes->options('student', 'Student::index');
    $routes->options('student/(:num)', 'Student::show/$1');
});






$routes->get('pages', [Pages::class, 'index']);
$routes->get('(:segment)', [Pages::class, 'view']);

