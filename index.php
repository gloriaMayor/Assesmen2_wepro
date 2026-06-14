<?php
// index.php - Router Utama

session_start();
require_once __DIR__ . '/config/database.php';

$url = $_GET['url'] ?? 'auth/login';
$url = rtrim($url, '/');
$segments = explode('/', $url);

$controllerName = ucfirst($segments[0] ?? 'auth') . 'Controller';
$method = $segments[1] ?? 'index';
$param = $segments[2] ?? null;

$controllerFile = __DIR__ . '/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    if (method_exists($controller, $method)) {
        $controller->$method($param);
    } else {
        http_response_code(404);
        echo "<h2>Method tidak ditemukan: $method</h2>";
    }
} else {
    http_response_code(404);
    echo "<h2>Controller tidak ditemukan: $controllerName</h2>";
}
