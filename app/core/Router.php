<?php
class Router {
    private $routes = [];

    public function add($method, $path, $callback) {
        $this->routes[] = compact('method', 'path', 'callback');
    }

    public function run() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($uri === $route['path'] && $method === $route['method']) {
                call_user_func($route['callback']);
                return;
            }
        }

        http_response_code(404);
        echo json_encode(["message" => "Route not found"]);
    }
}
