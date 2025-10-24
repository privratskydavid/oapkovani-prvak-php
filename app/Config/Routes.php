<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index'); //zakladni stranka webu presmeruje na stranku Home a metodu index
$routes->get('page2', 'Main::page2'); //pridana druha stranka
$routes->get('page3', 'Main::page3'); //pridana treti stranka
$routes->get('page4', 'Main::page4'); //pridana ctvrta stranka
