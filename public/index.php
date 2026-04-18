<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$path = rtrim($path, '/');
if ($path === '') {
    $path = '/';
}

// Static assets are served by the web server directly; if not, bail out.
if (str_starts_with($path, '/assets/') || str_starts_with($path, '/uploads/')) {
    http_response_code(404);
    exit;
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routes = [
    'GET'  => [
        '/'           => ['HomeController',     'index'],
        '/academy'    => ['AcademyController',  'index'],
        '/solutions'  => ['SolutionsController','index'],
        '/projects'   => ['ProjectsController', 'index'],
        '/about'      => ['AboutController',    'index'],
        '/contact'    => ['ContactController',  'index'],
        '/thanks'     => ['FormController',     'thanks'],
        '/sitemap.xml'=> ['SeoController',      'sitemap'],
        '/robots.txt' => ['SeoController',      'robots'],
    ],
    'POST' => [
        '/contact'           => ['FormController', 'contact'],
        '/academy/enroll'    => ['FormController', 'enroll'],
        '/solutions/quote'   => ['FormController', 'quote'],
        '/newsletter'        => ['FormController', 'newsletter'],
    ],
];

$handler = $routes[$method][$path] ?? null;

if ($handler === null) {
    http_response_code(404);
    view('404');
    exit;
}

[$controller, $action] = $handler;
$file = __DIR__ . '/../src/controllers/' . $controller . '.php';
if (!is_file($file)) {
    http_response_code(500);
    view('500');
    exit;
}
require_once $file;
$class = 'JamesTech\\Controllers\\' . $controller;
if (!class_exists($class)) {
    http_response_code(500);
    view('500');
    exit;
}
$instance = new $class();
$instance->{$action}();
