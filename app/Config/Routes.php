<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'Login::index');
$routes->get('siswa/dashboard', 'Student::dashboard');
$routes->get('siswa/kelas', 'Student::kelas');
$routes->get('siswa/profile', 'Student::profile');
$routes->get('siswa/assignment', 'Student::assignment');
