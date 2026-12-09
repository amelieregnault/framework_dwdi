<?php
declare(strict_types=1);

namespace Framework;

class Session
{

    public function __construct()
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(mixed $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(mixed $key): mixed
    {
        if (!array_key_exists($key, $_SESSION)) {
            return false;
        }
        return $_SESSION[$key];
    }

    public function remove(mixed $key): void
    {
        unset($_SESSION[$key]);
    }
    
}