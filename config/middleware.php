<?php

return [
    "message" => \App\Middleware\ChangeResponseExample::class,
    "trim" => \App\Middleware\ChangeRequestExample::class,
    "deny" => \App\Middleware\RedirectExemple::class,
    "login" => \App\Middleware\LoginMiddleware::class
];  