<?php
session_start();

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) require $file;
});

require __DIR__ . '/../app/Core/Router.php';
$router = new App\Core\Router();

$router->add('/', ['App\Controllers\HomeController', 'index']);
$router->add('/login', ['App\Controllers\AuthController', 'login']);
$router->add('/register', ['App\Controllers\AuthController', 'register']);
$router->add('/logout', ['App\Controllers\AuthController', 'logout']);
$router->add('/profile', ['App\Controllers\AuthController', 'profile']);
$router->add('/cart', ['App\Controllers\CartController', 'index']);
$router->add('/cart/add', ['App\Controllers\CartController', 'add']);
$router->add('/cart/update', ['App\Controllers\CartController', 'update']);
$router->add('/cart/remove', ['App\Controllers\CartController', 'remove']);
$router->add('/checkout', ['App\Controllers\CartController', 'checkout']);
$router->add('/admin', ['App\Controllers\AdminController', 'index']);
$router->add('/admin/status', ['App\Controllers\AdminController', 'updateStatus']);

$router->dispatch($_SERVER['REQUEST_URI']);
