<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/session.php';
Session::start();
require_once __DIR__ . '/../Helpers/functions.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Csrf.php';

set_exception_handler(function ($error) {
    error_log((string) $error);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>System error</title>' .
        '<main><h1>Something went wrong</h1><p>The request could not be completed. Please try again later.</p></main></html>';
});
