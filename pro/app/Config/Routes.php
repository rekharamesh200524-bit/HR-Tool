<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->group('vacancy', ['namespace' => 'App\Modules\Vacancy\Controllers'], function ($routes) {

    $routes->get('/', 'VacancyController::index');
    $routes->get('create', 'VacancyController::create');
    $routes->post('store', 'VacancyController::store');

    $routes->get('edit/(:num)', 'VacancyController::edit/$1');
    $routes->post('update/(:num)', 'VacancyController::update/$1');

    $routes->post('close/(:num)', 'VacancyController::close/$1');
});


$routes->group('masters', ['namespace' => 'App\Modules\Masters\Controllers'], function ($routes) {

    $routes->get('skills', 'SkillController::index');
    $routes->post('skills/store', 'SkillController::store');

    $routes->get('skills/edit/(:num)', 'SkillController::edit/$1');
    $routes->post('skills/update/(:num)', 'SkillController::update/$1');


    // Departments ✅
    $routes->get('departments', 'DepartmentController::index');
    $routes->post('departments/store', 'DepartmentController::store');
    $routes->get('departments/edit/(:num)', 'DepartmentController::edit/$1');
    $routes->post('departments/update/(:num)', 'DepartmentController::update/$1');



});
    // Job Titles
$routes->get('masters/jobtitles', 'JobTitleController::index', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->post('masters/jobtitles/store', 'JobTitleController::store', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->get('masters/jobtitles/edit/(:num)', 'JobTitleController::edit/$1', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->post('masters/jobtitles/update/(:num)', 'JobTitleController::update/$1', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);
// Locations
$routes->get('masters/locations', 'LocationController::index', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->post('masters/locations/store', 'LocationController::store', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->get('masters/locations/edit/(:num)', 'LocationController::edit/$1', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);

$routes->post('masters/locations/update/(:num)', 'LocationController::update/$1', [
    'namespace' => 'App\Modules\Masters\Controllers'
]);
$routes->get('vacancy/(:num)', 'VacancyController::show/$1', [
    'namespace' => 'App\Modules\Vacancy\Controllers'
]);



