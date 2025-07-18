<?php

namespace App\Core\Routes;

final class Router
{
    protected $routes = [];

    public function add($method, $uri, $controller, $action)
    { 
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => $method,
            'action' => $action,
        ];
        return $this;
    }

    public function get($uri, $controller, $action) 
    {
        return $this->add('GET', $uri, $controller, $action);
    }
    public function route($uri, $method) 
    {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
                $controller = $route['controller'];
                $action = $route['action'];
                return (new $controller())->$action();
            }
        }
            $this->abort();
    }
    protected function abort($code = 404) {
        http_response_code($code);
        die();
    }    
}
    