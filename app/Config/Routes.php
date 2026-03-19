<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::upload');
$routes->post('/upload_submit', 'Main::upload_submit');
