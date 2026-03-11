<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$registerRoutes = static function (RouteCollection $routes, string $prefix = ''): void {
    $path = static function (string $uri) use ($prefix): string {
        $uri = ltrim($uri, '/');
        if ($prefix === '') {
            return $uri === '' ? '/' : $uri;
        }

        return $uri === '' ? $prefix : $prefix . '/' . $uri;
    };

    $routes->get($path(''), 'Pages::index');

    $routes->get($path('admin/login'), 'Admin\AuthController::loginForm');
    $routes->post($path('admin/login'), 'Admin\AuthController::login');
    $routes->get($path('admin/logout'), 'Admin\AuthController::logout', ['filter' => 'adminauth']);
    $routes->get($path('admin'), 'Admin\DashboardController::index', ['filter' => 'adminauth']);
    $routes->get($path('admin/mesaje'), 'Admin\MessagesController::index', ['filter' => 'adminauth']);
    $routes->get($path('admin/mesaje/(:num)'), 'Admin\MessagesController::show/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/mesaje/(:num)/status'), 'Admin\MessagesController::updateStatus/$1', ['filter' => 'adminauth']);
    $routes->get($path('admin/programari'), 'Admin\BookingsController::index', ['filter' => 'adminauth']);
    $routes->get($path('admin/programari/calendar'), 'Admin\BookingsController::calendar', ['filter' => 'adminauth']);
    $routes->get($path('admin/programari/nou'), 'Admin\BookingsController::createForm', ['filter' => 'adminauth']);
    $routes->post($path('admin/programari/nou'), 'Admin\BookingsController::create', ['filter' => 'adminauth']);
    $routes->get($path('admin/programari/(:num)'), 'Admin\BookingsController::show/$1', ['filter' => 'adminauth']);
    $routes->get($path('admin/programari/(:num)/edit'), 'Admin\BookingsController::editForm/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/programari/(:num)/edit'), 'Admin\BookingsController::update/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/programari/(:num)/status'), 'Admin\BookingsController::updateStatus/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/programari/(:num)/delete'), 'Admin\BookingsController::delete/$1', ['filter' => 'adminauth']);
    $routes->get($path('admin/servicii'), 'Admin\ServicesController::index', ['filter' => 'adminauth']);
    $routes->get($path('admin/servicii/nou'), 'Admin\ServicesController::createForm', ['filter' => 'adminauth']);
    $routes->post($path('admin/servicii/nou'), 'Admin\ServicesController::create', ['filter' => 'adminauth']);
    $routes->get($path('admin/servicii/(:num)/edit'), 'Admin\ServicesController::editForm/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/servicii/(:num)/edit'), 'Admin\ServicesController::update/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/servicii/(:num)/status'), 'Admin\ServicesController::updateStatus/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/servicii/(:num)/delete'), 'Admin\ServicesController::delete/$1', ['filter' => 'adminauth']);
    $routes->get($path('admin/utilizatori'), 'Admin\UsersController::index', ['filter' => 'adminauth']);
    $routes->post($path('admin/utilizatori'), 'Admin\UsersController::create', ['filter' => 'adminauth']);
    $routes->post($path('admin/utilizatori/(:num)/status'), 'Admin\UsersController::updateStatus/$1', ['filter' => 'adminauth']);
    $routes->post($path('admin/utilizatori/(:num)/parola'), 'Admin\UsersController::updatePassword/$1', ['filter' => 'adminauth']);
    $routes->get($path('admin/cont'), 'Admin\UsersController::account', ['filter' => 'adminauth']);
    $routes->post($path('admin/cont/parola'), 'Admin\UsersController::changeMyPassword', ['filter' => 'adminauth']);

    $routes->post($path('contact.php'), 'Forms::contact');
    $routes->post($path('booking.php'), 'Forms::booking');
    $routes->get($path('api/programari/sloturi'), 'Api\BookingAvailabilityController::slots');
    $routes->match(['get', 'post'], $path('(:segment)'), 'Pages::show/$1');
};

$registerRoutes($routes);
$registerRoutes($routes, 'malone');
$registerRoutes($routes, 'malone/public');
