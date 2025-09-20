<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);


$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('students', 'Admin\Student::index');
    $routes->get('students/create', 'Admin\Student::create');
    $routes->post('students/store', 'Admin\Student::store');
    $routes->get('students/edit/(:num)', 'Admin\Student::edit/$1');
    $routes->post('students/update/(:num)', 'Admin\Student::update/$1');
    $routes->get('students/delete/(:num)', 'Admin\Student::delete/$1');


    $routes->get('courses', 'Admin\Courses::index');
    $routes->get('courses/create', 'Admin\Courses::create');
    $routes->post('courses/store', 'Admin\Courses::store');
    $routes->get('courses/edit/(:num)', 'Admin\Courses::edit/$1');
    $routes->post('courses/update/(:num)', 'Admin\Courses::update/$1');
    $routes->get('courses/delete/(:num)', 'Admin\Courses::delete/$1');
});


$routes->group('mission-4', function ($routes) {
    $routes->get('courses', 'Mission4::courses');
    $routes->get('admin', 'Mission4::admin');
});

$routes->group('courses', ['filter' => 'role:student'], function ($routes) {
    $routes->get('/', 'Course::index');
    $routes->get('enroll/(:num)', 'Course::enroll/$1');
    $routes->get('my', 'Course::myCourses');
});

