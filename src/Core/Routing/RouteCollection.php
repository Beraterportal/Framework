<?php

namespace Framework\Core\Routing;

use IteratorAggregate;
use Traversable;

/**
 * Represents a sealable collection of HTTP routes.
 *
 * @implements IteratorAggregate<int, Route>
 */
class RouteCollection implements IteratorAggregate
{
    private array $routes;

    /**
     * Initializes a new instance of the {@see RouteCollection} class.
     */
    public function __construct()
    {
        $this->routes = [];
    }

    /**
     * Registers a new route for the route list.
     *
     * @param Route $route The route to register.
     * @return bool True if the route is successfully registered; otherwise, false.
     */
    public function registerRoute(Route $route): bool
    {
        if (array_find($this->routes, fn($r) => $r->name === $route->name) !== null)
            return false;

        $this->routes[] = $route;
        return true;
    }

    /**
     * Retrieves the registered route for the specified name.
     *
     * @param string $name The name of the route.
     * @return ?callable The route to retrieve or null of no route with the specified name could be found.
     */
    public function findByName(string $name): ?Route
    {
        return array_find($this->routes, fn($route) => $route->name === $name);
    }

    public function getIterator(): Traversable
    {
        return new \ArrayIterator($this->routes);
    }
}