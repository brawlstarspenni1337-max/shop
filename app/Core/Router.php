<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function add($path, $callback) {
        $this->routes[$path] = $callback;
    }

    public function dispatch($uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = str_replace(['/shop/public', '/public', 'index.php'], '', $path);
        if ($path == '' || $path == '/') $path = '/';

        if (isset($this->routes[$path])) {
            $c = $this->routes[$path][0];
            $m = $this->routes[$path][1];
            $controller = new $c();
            $controller->$m();
        } else {
            http_response_code(404);
            echo "<h1>404 - Страница не найдена</h1>";
        }
    }
}
