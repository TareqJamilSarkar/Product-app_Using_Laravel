<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next)
    {
        $username = 'Tareq';
        $password = 'Tareq780';

        $user = $request->getUser();
        $pass = $request->getPassword();

        if ($user === $username && $pass === $password) {
            return $next($request);
        }

        $headers = ['WWW-Authenticate' => 'Basic realm="Admin Area"'];
        return response('Unauthorized', Response::HTTP_UNAUTHORIZED, $headers);
    }
}
