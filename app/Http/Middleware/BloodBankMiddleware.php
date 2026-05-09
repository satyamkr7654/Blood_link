<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BloodBankMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role === 'blood_bank') {
            return $next($request);
        }
        abort(403, 'Sirf Blood Bank access kar sakta hai.');
    }
}