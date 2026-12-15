<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $user = config('admin.user');
        $pass = config('admin.pass');

        if (
            !$pass
            || !hash_equals((string) $user, (string) $request->getUser())
            || !hash_equals((string) $pass, (string) $request->getPassword())
        ) {
            return response('Unauthorized', 401, ['WWW-Authenticate' => 'Basic realm="Admin"']);
        }

        return $next($request);
    }
}
