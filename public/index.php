<?php
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Core/View.php';
require_once __DIR__ . '/../src/Model/Page.php';
require_once __DIR__ . '/../src/Model/Product.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/CatalogController.php';
require_once __DIR__ . '/../src/Controller/ErrorController.php';

$page = new Page(__DIR__ . '/../data/pages.json');
$router = new Router(__DIR__ . '/../data/routes.csv');
$controllers = [
    'HomeController' => new HomeController($page),
    'CatalogController' => new CatalogController($page, new Product()),
    'ErrorController' => new ErrorController($page)
];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
[$controller, $action] = $router->match($_SERVER['REQUEST_METHOD'], $path);
$controllers[$controller]->$action();
