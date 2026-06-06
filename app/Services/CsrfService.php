<?php

namespace App\Services;

class CsrfService
{
    private const  TOKEN_KEY = 'csrf_token';

    public function validateToken(string $formtoken): bool
    {
        $sessionToken = $_SESSION[self::TOKEN_KEY] ?? null;
        if ($sessionToken === null) {
            return false;
        }
        return hash_equals($sessionToken, $formtoken);
    }
    public function getToken(): string
    {
        if (isset($_SESSION[self::TOKEN_KEY]) && is_string($_SESSION[self::TOKEN_KEY])) {
            return $_SESSION[self::TOKEN_KEY];
        }
        $newToken = bin2hex(random_bytes(32));
        $_SESSION[self::TOKEN_KEY] = $newToken;
        return $newToken;
    }
}
