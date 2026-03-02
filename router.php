<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$docroot = __DIR__;
$file = $docroot . $uri;
if ($uri !== '/' && file_exists($file) && is_file($file)) { return false; }
$routes = [
  '/portal/techniker/projektboerse' => '/portal/technician/projects.php',
  '/portal/techniker' => '/portal/technician/dashboard.php',
  '/portal/admin' => '/portal/admin/dashboard.php',
  '/impressum' => '/impressum.php',
];
if (isset($routes[$uri])) { require $docroot . $routes[$uri]; exit; }
require $docroot . '/index.php';
