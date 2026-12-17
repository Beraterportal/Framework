<?php

namespace Framework\Core\Routing\Middlewares;

use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RequestHandler;

/**
 * Represents a middleware that checks whether a request is sent from an authenticated user.
 *
 * @implements Middleware
 */
readonly class AuthenticationMiddleware implements Middleware
{
    public string $name;

    /**
     * Initializes a new instance of the {@see AuthenticationMiddleware} class.
     */
    public function __construct()
    {
        $this->name = self::class;
    }

    public function handle(Request $request, RequestHandler $next): Response
    {
        $result = isset($request->session);
        if (!$result)
            return new Response("Authentication failed", 400);
        return $next->handle($request);
    }
}