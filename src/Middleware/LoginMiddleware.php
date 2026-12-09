<?php

declare(strict_types=1);

namespace App\Middleware;

use Framework\Middleware\MiddlewareInterface;
use Framework\Middleware\RequestHandlerInterface;
use Framework\Request;
use Framework\Response;
use Framework\Session;

class LoginMiddleware implements MiddlewareInterface
{
    public function __construct(
        private Response $response,
        private Session $session
    )
    {
    }

    public function process(Request $request, RequestHandlerInterface $next): Response
    {
        if (!$this->session->get("user")) {
            $this->response->redirect("/login");
            return $this->response;
        }

        return $next->handle($request);
    }
}