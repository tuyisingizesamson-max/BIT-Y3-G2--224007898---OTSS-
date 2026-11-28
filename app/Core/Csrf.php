<?php

class Csrf
{
    public static function generate()
    {
        if (!isset($_SESSION['csrf'])) {

            $_SESSION['csrf'] =
                bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function validate($token)
    {
        return is_string($token) &&
            isset($_SESSION['csrf']) &&
            hash_equals($_SESSION['csrf'], $token);
    }

    public static function requireValid($token)
    {
        if (!self::validate($token)) {
            http_response_code(419);
            exit('Your session expired. Please reload the page and try again.');
        }
    }
}