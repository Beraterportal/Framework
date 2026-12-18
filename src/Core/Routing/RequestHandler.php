<?php

namespace Framework\Core\Routing;

use Framework\Core\Request;
use Framework\Core\Response;

/**
 * Represents a handler for HTTP requests.
 */
interface RequestHandler
{
    /**
     * Handles a request.
     *
     * @param Request $request The incoming request.
     * @return Response A HTTP response representing the handler's result.
     */
    public function handle(Request $request): Response;
}