<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Forms');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);



$routes->get('/', 'Forms::index');

/*
|--------------------------------------------------------------------------
| Forms CRUD
|--------------------------------------------------------------------------
*/

$routes->group('forms', function ($routes) {

    // Dashboard
    $routes->get('/', 'Forms::index');
    $routes->get('', 'Forms::index');

    // Create
    $routes->get('create', 'Forms::create');
    $routes->post('store', 'Forms::store');

    // Read (Preview)
    $routes->get('show/(:num)', 'Forms::show/$1');

    // Update
    $routes->get('edit/(:num)', 'Forms::edit/$1');
    $routes->post('update/(:num)', 'Forms::update/$1');

    // Delete
    $routes->get('delete/(:num)', 'Forms::delete/$1');

    /*
    |--------------------------------------------------------------------------
    | Builder
    |--------------------------------------------------------------------------
    */

    $routes->get('builder/(:num)', 'Forms::builder/$1');
    $routes->post('builder/save/(:num)', 'Forms::saveBuilder/$1');

    $routes->post('field/add/(:num)', 'Forms::addField/$1');
    $routes->post('field/update/(:num)', 'Forms::updateField/$1');
    $routes->get('field/delete/(:num)', 'Forms::deleteField/$1');

    /*
    |--------------------------------------------------------------------------
    | Publish
    |--------------------------------------------------------------------------
    */

    $routes->get('publish/(:num)', 'Forms::publish/$1');

    /*
    |--------------------------------------------------------------------------
    | Public Form Submission
    |--------------------------------------------------------------------------
    */

    $routes->post('submit/(:num)', 'Forms::submit/$1');

    /*
    |--------------------------------------------------------------------------
    | Responses
    |--------------------------------------------------------------------------
    */

    $routes->get('responses/(:num)', 'Forms::responses/$1');
    $routes->get('response/(:num)', 'Forms::viewResponse/$1');

});


/*
|--------------------------------------------------------------------------
| AJAX
|--------------------------------------------------------------------------
*/

$routes->group('ajax', function ($routes) {

    $routes->post('field/save', 'Forms::saveField');

    $routes->post('field/delete', 'Forms::ajaxDeleteField');

    $routes->get('fields/(:num)', 'Forms::loadFields/$1');

});


/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
*/

$routes->group('api', function ($routes) {

    $routes->get('forms', 'Forms::apiForms');

    $routes->get('forms/(:num)', 'Forms::apiForm/$1');

    $routes->post('forms', 'Forms::apiStore');

});