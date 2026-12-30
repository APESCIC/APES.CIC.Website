<?php

declare(strict_types=1);

$route = $argv[1] ?? '/';
$_SERVER['REQUEST_URI'] = $route;
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['QUERY_STRING'] = (string) (parse_url($route, PHP_URL_QUERY) ?? '');

require dirname(__DIR__).'/public/index.php';
