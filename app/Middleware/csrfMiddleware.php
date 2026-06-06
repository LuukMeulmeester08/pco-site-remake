<?php

namespace App\Middleware;

use App\Services\CsrfService;
use Framework\Request;
use Framework\Response;

class csrfMiddleware
{
    public function __construct(private CsrfService $csrfService)
    {
    }
    public function handle(Request $request, callable $next): Response
    {
        if ($request->method === 'POST') {
            $formToken = $request->get('csrf_token') ?? '';
            if (!$this->csrfService->validateToken($formToken)) {
                $response = new Response();
                $response->responseCode = 403;
                $response->body = 'Invalid CSRF token';
                return $response;
            }
        }
        return $next($request);
    }
}
