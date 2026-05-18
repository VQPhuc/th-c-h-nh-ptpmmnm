<?php
define('BASE_PATH', __DIR__);

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);

// Xóa prefix "/" nếu còn sót lại
$url = preg_replace('#^/?#i', '', $url);

$parts = explode('/', $url);

$controllerName = (isset($parts[0]) && $parts[0] != '')
    ? ucfirst($parts[0]) . 'Controller'
    : 'ProductController';

$action = (isset($parts[1]) && $parts[1] != '') ? $parts[1] : 'index';

$controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . htmlspecialchars($controllerName));
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . htmlspecialchars($action));
}

call_user_func_array([$controller, $action], array_slice($parts, 2));