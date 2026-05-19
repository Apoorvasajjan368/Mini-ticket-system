<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Ticket::index');

$routes->post('ticket/store', 'Ticket::store');

$routes->post('ticket/status/(:num)', 'Ticket::updateStatus/$1');