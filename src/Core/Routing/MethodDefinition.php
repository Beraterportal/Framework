<?php

namespace Framework\Core\Routing;

use Framework\Core\Routing\Middlewares\MiddlewareCollection;
use Framework\Core\Routing\Middlewares\MiddlewareDefinition;
use RuntimeException;

/**
 * Represents the definition of a HTTP method.
 */
readonly class MethodDefinition
{
    /**
     * @var MethodHandler Represents the handler
     */
    public MethodHandler $handler;
    /**
     * @var MiddlewareCollection Represents the collection of middlewares registered for this method.
     */
    public MiddlewareCollection $middlewares;

    /**
     * Initializes a new instance of the {@see MethodDefinition} class.
     *
     * @param callable $handler A callable that is executed when this method is addressed. This callable should be responsible to run the controller for this method.
     */
    public function __construct(callable $handler)
    {
        $this->handler = new MethodHandler($handler);
        $this->middlewares = new MiddlewareCollection();
    }

    /**
     * Registers a new middleware for this method.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return bool True if the middleware is successfully registered; otherwise, false.
     * @throws RuntimeException If the method definition is already sealed.
     */
    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        return $this->middlewares->registerMiddleware($middleware);
    }
}