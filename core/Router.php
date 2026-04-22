<?php

class Router
{
    private array $routes = [];

    public function get(string $uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function resolve(string $method, string $uri)
    {
        if (!isset($this->routes[$method])) {
            echo "404 not found";
            return;
        }

        foreach ($this->routes[$method] as $route => $action) {

            $pattern = preg_replace(
                '#\{[a-zA-Z]+\}#',
                '([^/]+)',
                $route
            );

            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {

                array_shift($matches);

                if (is_array($action)) {
                    $controller = new $action[0];
                    $methodName = $action[1];

                    $controller->$methodName(...$matches);
                } else {
                    call_user_func_array($action, $matches);
                }

                return;
            }
        }

        echo "404 not found";
    }
}