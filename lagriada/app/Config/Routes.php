<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('attendance', 'Attendance::index');
$routes->post('attendance/mark', 'Attendance::mark');
$routes->get('attendance/history', 'Attendance::history');
