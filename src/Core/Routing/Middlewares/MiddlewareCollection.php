<?php

namespace Framework\Core\Routing\Middlewares;

use RuntimeException;

/**
 * Represents a collection of middleware definitions.
 */
class MiddlewareCollection
{
    /** @var MiddlewareDefinition[] */
    private array $middlewares = [];

    /**
     * Initializes a new instance of the {@see MiddlewareCollection} class.
     */
    public function __construct() {
    }

    /**
     * Registers a new middleware.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return bool True if the middleware is successfully registered; otherwise, false.
     * @throws RuntimeException If the collection is already sealed.
     */
    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        $this->middlewares[] = $middleware;
        return true;
    }

    /**
     * Retrieves the registered middlewares.
     *
     * @return MiddlewareDefinition[] An array containing the registered middlewares.
     */
    public function get(): array
    {
        return $this->middlewares;
    }
}