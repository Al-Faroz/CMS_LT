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
    $routes->get('settings', 'Settings::index', ['filter' => 'permission:settings.manage']);
    $routes->post('settings/ckeditor', 'Settings::save', ['filter' => 'permission:settings.manage']);

    $routes->get('pages', 'Pages::index', ['filter' => 'permission:pages.view']);
    $routes->get('pages/new', 'Pages::createForm', ['filter' => 'permission:pages.create']);
    $routes->post('pages', 'Pages::create', ['filter' => 'permission:pages.create']);
    $routes->get('pages/trash', 'Pages::trash', ['filter' => 'permission:pages.view']);
    $routes->get('pages/(:num)/edit', 'Pages::edit/$1', ['filter' => 'permission:pages.update']);
    $routes->get('pages/(:num)/editor', 'PageEditor::index/$1', ['filter' => 'permission:page_blocks.view']);
    $routes->post('pages/(:num)/editor', 'PageEditor::save/$1', ['filter' => 'permission:page_blocks.update']);
    $routes->post('pages/(:num)', 'Pages::update/$1', ['filter' => 'permission:pages.update']);
    $routes->post('pages/(:num)/publish', 'Pages::publish/$1', ['filter' => 'permission:pages.publish']);
    $routes->post('pages/(:num)/delete', 'Pages::delete/$1', ['filter' => 'permission:pages.delete']);
    $routes->post('pages/(:num)/restore', 'Pages::restore/$1', ['filter' => 'permission:pages.restore']);
    $routes->post('roles/(:num)/permissions', 'Users::saveRolePermissions/$1', ['filter' => 'permission:roles.manage']);
});
