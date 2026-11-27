<?php

$routes = [
    "Productos" => [
        "index" => "GET",
        "listar" => "GET",
        "apiGetFiltros" => "GET",
    ],
];

if (!isset($routes[$controller][$method]) || count($parts) > 2) {
    require "Controllers/ErrorController.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== $routes[$controller][$method]) {
    http_response_code(405);
    header("Allow: " . $routes[$controller][$method]);
    exit;
}

$controllerFile = "Controllers/{$controller}Controller.php";
if (!file_exists($controllerFile)) {
    require "Controllers/ErrorController.php";
    exit;
}

require_once $controllerFile;
$object = new ("{$controller}Controller");
$object->$method();
