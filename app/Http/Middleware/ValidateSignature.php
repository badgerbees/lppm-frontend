<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\ValidateSignature as Middleware;

class ValidateSignature extends Middleware
{
    /**
     * The names of the query string parameters that should be ignored.
     *
     * @var array
     */
    protected $except = [
        //
    ];
}
