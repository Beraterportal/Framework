<?php

namespace Framework\Core\App;

use Framework\Core\Exceptions\MethodNotAllowedException;
use Framework\Core\Exceptions\NotFoundException;
use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RouteBuilder;
use Framework\Core\Routing\Router;
use Framework\Database\Database;

readonly abstract class Application
{
    protected Router $router;

    public function __construct(protected Database $database)
    {
        $this->router = new Router($this->registerRoutes()->build());
    }

    public abstract function registerRoutes(): RouteBuilder;

    public function handleRequest(Request $request): Response
    {
        try {
            $response = $this->router->dispatch($request);
            $response->headers[] = "Content-Type: application/json; charset=UTF-8";
        } catch (MethodNotAllowedException|NotFoundException $e) {
            $response = new Response(get_class($e), $e instanceof NotFoundException ? 404 : 405);
            $response->body = [$e->getMessage()];
            $response->headers = ["Content-Type: application/json; charset=UTF-8"];
        }
        return $response;
    }
}