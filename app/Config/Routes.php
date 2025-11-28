<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Dashboard Routes
$routes->get('/', 'Dashboard::index');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'authCheck']);
$routes->get('dashboard', 'Dashboard::index');
$routes->get('sample-page', 'Dashboard::samplePage');
$routes->get('sample-page', 'Dashboard::samplePage');


// UI Routes
$routes->get('ui-buttons', 'UI::buttons');
$routes->get('ui-alerts', 'UI::alerts');
$routes->get('/square', 'SquareController::alerts');
$routes->post('/square_result', 'UI::calculate');

$routes->get('ui-cards', 'UI::cards');
$routes->get('ui-forms', 'UI::forms');
$routes->post('ui/submitOrder', 'UI::submitOrder');
$routes->get('stationary-order', 'UI::forms');
$routes->get('ui-typography', 'UI::typography');
$routes->get('icon-tabler', 'UI::iconTabler');

// Authentication Routes
$routes->get('login', 'Auth::login');
$routes->post('dologin', 'Auth::doLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::store');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::doRegister');
$routes->get('logout', 'Auth::logout');


//manipulation 
$routes->get('/data-manipulation', 'DataManipulation::index');
