<?php
require_once "app/config/Database.php";
require_once "app/controllers/ClienteController.php";
require_once "app/controllers/MesaController.php";
require_once "app/controllers/ReservacionController.php";

$url = isset($_GET['url']) ? $_GET['url'] : 'clientes/list';
$parts = explode('/', $url);

$controllerName = ucfirst($parts[0]) . "Controller";
$method = isset($parts[1]) ? $parts[1] : "list";
$param = isset($parts[2]) ? $parts[2] : null;

if (!class_exists($controllerName)) {
    die("Controlador no encontrado: $controllerName");
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    die("Método no encontrado: $method");
}

if ($param) {
    $controller->$method($param);
} else {
    $controller->$method();
}
?>
