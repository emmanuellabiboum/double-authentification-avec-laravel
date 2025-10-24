<?php

namespace App\Http;

class Kernel
{
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,

    ];
}
