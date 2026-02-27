<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../models/Model.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../controllers/' . $class . '.php',
        __DIR__ . '/../models/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Redireciona para login se não autenticado e tentando acessar rota protegida
$publicControllers = ['AuthController'];

$controllerName = isset($_GET['controller']) ? $_GET['controller'] . 'Controller' : 'DashboardController';
$actionName = $_GET['action'] ?? 'index';

if (!in_array($controllerName, $publicControllers, true)) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /index.php?controller=auth&action=login');
        exit;
    }
}

if (!class_exists($controllerName)) {
    http_response_code(404);
    echo 'Controller não encontrado.';
    exit;
}

$controller = new $controllerName();

if (!method_exists($controller, $actionName)) {
    http_response_code(404);
    echo 'Ação não encontrada.';
    exit;
}

$controller->{$actionName}();