<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('health', 'Home::health');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->get('admin', 'Admin::index', [
    'filter' => ['auth', 'permission:dashboard.view'],
]);

$routes->group('admin', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('users', 'Users::index', ['filter' => 'permission:accounts.view']);
    $routes->get('users/new', 'Users::createForm', ['filter' => 'permission:accounts.create']);
    $routes->post('users', 'Users::create', ['filter' => 'permission:accounts.create']);
    $routes->get('users/(:num)/edit', 'Users::edit/$1', ['filter' => 'permission:accounts.update']);
    $routes->post('users/(:num)', 'Users::update/$1', ['filter' => 'permission:accounts.update']);
    $routes->get('roles', 'Users::roles', ['filter' => 'permission:roles.manage']);
    $routes->get('audit', 'Audit::index', ['filter' => 'permission:audit.view']);
    $routes->post('roles/(:num)/permissions', 'Users::saveRolePermissions/$1', ['filter' => 'permission:roles.manage']);
});
