<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$path = explode('/', $path);

$controller = 'products';
$action = 'index';

// Verificar se existem e não estão vazios
if (isset($path[2]) && !empty($path[2])) {
    $controller = $path[2];
}

if (isset($path[3]) && !empty($path[3])) {
    $action = $path[3];
}

require_once 'src/controllers/' . $controller . '.php';
$controllerInstance = new $controller();
$controllerInstance->$action();
