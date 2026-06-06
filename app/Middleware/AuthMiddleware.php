<?php

namespace App\Middleware;

use App\Services\AuthService;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;

class AuthMiddleware
{
    public function __construct(private AuthService $authService, private ResponseFactory $responseFactory)
    {
    }
    public function handle(Request $request, callable $next): Response
    {
        $username = $_SESSION['username'] ?? null;
        if ($username) {
            $user = $this->authService->validateUser($username);
            if ($user) {
                $request->setAttribute('user', $user);
            }
        }
        return $next($request);
    }
    public function requireAuth(Request $request, callable $next): Response
    {
        $user = $request->getAttribute('user');
        if (!$user) {
            return $this->responseFactory->redirect('/login');
        }
        return $next($request);
    }
    public function requireOwner(Request $request, callable $next): Response
    {
        $user = $request->getAttribute('user');
        if (!$user || $user->role !== 'owner') {
            return $this->responseFactory->redirect('/');
        }
        return $next($request);
    }
}
