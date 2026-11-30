<?php
declare(strict_types=1);

namespace ExpenseFlow\http;

use ExpenseFlow\exceptions\MethodNotAllowedException;
use ExpenseFlow\exceptions\NotFoundException;

class Router
{

    /** @var array<int, array{method: string, regex: string, handler: callable}> */
    private array $routes = [];

    /**
     * @param string $method
     * @param string $path
     * @param callable $handler
     * @return void
     */
    private function add(string $method, string $path, callable $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?<$1>[^/]+)', $path) . '$#';

        $this->routes[] = [
            'method' => $method,
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    /**
     * @param string $path
     * @param callable $handler
     * @return void
     */
    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /**
     * @param string $path
     * @param callable $handler
     * @return void
     */
    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * @param string $path
     * @param callable $handler
     * @return void
     */
    public function put(string $path, callable $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    /**
     * @param string $path
     * @param callable $handler
     * @return void
     */
    public function delete(string $path, callable $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }
    

    /**
     * @param Request $request
     * @return void
     */
    public function dispatch(Request $request): void
    {
        $path = $request->getPath();
        $method = $request->getMethod();

        $pathMatched = false;

        foreach($this->routes as $route) {
            if(preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }

            $pathMatched = true;

            if($route['method'] !== $method) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $request->setParams($params);

            $route['handler']($request);
            return;
        }

        if($pathMatched) {
            throw new MethodNotAllowedException('The requested HTTP method is not supported for this route.');
        }

        throw new NotFoundException('No route is registered for the requested path.');
    }

}