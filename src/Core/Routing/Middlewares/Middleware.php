<?php

namespace Framework\Core\Routing\Middlewares;

use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RequestHandler;

/**
 * Represents the interface every middleware must implement.
 */
interface Middleware
{
    /**
     * @var string The name of the middleware.
     */
    public string $name {
        get;
    }

    /**
     * Handles the specified request and starts the next request handler.
     *
     * @param Request $request The request that came in.
     * @param RequestHandler $next The next request handler to execute.
     * @return Response A HTTP response representing the success or failure of the handling.
     */
    public function handle(Request $request, RequestHandler $next): Response;
}