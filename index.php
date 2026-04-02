<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$controllerName = ucfirst(strtolower($_GET['controller'] ?? 'home')) . 'Controller';
$action = $_GET['action'] ?? 'index';

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    exit('Controller không tồn tại.');
}

require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    exit('Action không tồn tại.');
}

$controller->$action();
