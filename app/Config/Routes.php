<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'PublicPages::home');
$routes->get('health', 'Home::health');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->get('admin', 'Admin::index', [
    'filter' => ['auth', 'permission:dashboard.view'],
]);

$routes->group('admin', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('navigation', 'Navigation::index', ['filter' => 'permission:navigation.view']);
    $routes->get('navigation/trash', 'Navigation::trash', ['filter' => 'permission:navigation.view']);
    $routes->get('navigation/new/(:segment)', 'Navigation::form/$1', ['filter' => 'permission:navigation.create']);
    $routes->get('navigation/(:segment)/(:num)/edit', 'Navigation::form/$1/$2', ['filter' => 'permission:navigation.update']);
    $routes->post('navigation/menu', 'Navigation::saveMenu', ['filter' => 'permission:navigation.create']);
    $routes->post('navigation/menu/(:num)', 'Navigation::saveMenu/$1', ['filter' => 'permission:navigation.update']);
    $routes->post('navigation/submenu', 'Navigation::saveSubmenu', ['filter' => 'permission:navigation.create']);
    $routes->post('navigation/submenu/(:num)', 'Navigation::saveSubmenu/$1', ['filter' => 'permission:navigation.update']);
    $routes->post('navigation/tree', 'Navigation::saveTree', ['filter' => 'permission:navigation.reorder']);
    $routes->post('navigation/(:segment)/(:num)/status', 'Navigation::changeStatus/$1/$2', ['filter' => 'permission:navigation.update']);
    $routes->post('navigation/(:segment)/(:num)/delete', 'Navigation::delete/$1/$2', ['filter' => 'permission:navigation.delete']);
    $routes->post('navigation/(:segment)/(:num)/restore', 'Navigation::restore/$1/$2', ['filter' => 'permission:navigation.restore']);
    $routes->post('navigation/(:segment)/(:num)/reorder/(:segment)', 'Navigation::reorder/$1/$2/$3', ['filter' => 'permission:navigation.reorder']);

    $routes->get('objects', 'Objects::index', ['filter' => 'permission:objects.view']);
    $routes->get('objects/trash', 'Objects::trash', ['filter' => 'permission:objects.view']);
    $routes->get('objects/new', 'Objects::createForm', ['filter' => 'permission:objects.create']);
    $routes->post('objects', 'Objects::save', ['filter' => 'permission:objects.create']);
    $routes->get('objects/(:num)/edit', 'Objects::edit/$1', ['filter' => 'permission:objects.update']);
    $routes->post('objects/(:num)', 'Objects::save/$1', ['filter' => 'permission:objects.update']);
    $routes->post('objects/(:num)/status', 'Objects::changeStatus/$1', ['filter' => 'permission:objects.update']);
    $routes->post('objects/(:num)/delete', 'Objects::delete/$1', ['filter' => 'permission:objects.delete']);
    $routes->post('objects/(:num)/restore', 'Objects::restore/$1', ['filter' => 'permission:objects.restore']);
    $routes->post('objects/(:num)/purge', 'Objects::purge/$1', ['filter' => 'permission:objects.purge']);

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
    $routes->get('pages/object-preview/(:num)', 'PageEditor::objectPreview/$1', ['filter' => 'permission:page_blocks.view']);
    $routes->get('pages/(:num)/editor', 'PageEditor::index/$1', ['filter' => 'permission:page_blocks.view']);
    $routes->post('pages/(:num)/editor', 'PageEditor::save/$1', ['filter' => 'permission:page_blocks.update']);
    $routes->post('pages/(:num)', 'Pages::update/$1', ['filter' => 'permission:pages.update']);
    $routes->post('pages/(:num)/publish', 'Pages::publish/$1', ['filter' => 'permission:pages.publish']);
    $routes->post('pages/(:num)/delete', 'Pages::delete/$1', ['filter' => 'permission:pages.delete']);
    $routes->post('pages/(:num)/restore', 'Pages::restore/$1', ['filter' => 'permission:pages.restore']);
    $routes->post('roles/(:num)/permissions', 'Users::saveRolePermissions/$1', ['filter' => 'permission:roles.manage']);
});

// Public page slugs are resolved after all reserved application routes.
$routes->get('(:segment)', 'PublicPages::show/$1');
