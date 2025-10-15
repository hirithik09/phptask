<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login-calc', 'LoginCalc::index');//class name=LoginCalc and the route name=login-calc
$routes->post('login-calc/verifylogin', 'LoginCalc::verifylogin');//class name=LoginCalc and the route name=login-calc
$routes->get('csv', 'CsvFile::index');


