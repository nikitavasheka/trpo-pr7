<?php
class Router
{
    private array $routes = [];

    public function __construct(string $file)
    {
        $handle = fopen($file, 'r');
        fgetcsv($handle, 0, ';', '"', '');
        while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
            [$method, $path, $controller, $action] = $row;
            $this->routes[$method][$path] = [$controller, $action];
        }
        fclose($handle);
    }

    public function match(string $method, string $path): array
    {
        return $this->routes[$method][$path] ?? ['ErrorController', 'notFound'];
    }
}
