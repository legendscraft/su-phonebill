<?php

namespace App\Jobs\Middleware;



use Illuminate\Foundation\Http\Middleware\TrimStrings as BaseTrimmer;


class TrimStrings  extends BaseTrimmer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    protected $except = [
        'password',
        'password_confirmation',
    ];
}
