<?php

namespace App\Framework;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verify(?string $token): bool
    {
        $real = $_SESSION['_csrf'] ?? '';
        return $real && $token && hash_equals($real, $token);
    }
}