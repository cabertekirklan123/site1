<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;

class AuthenticateAccess
{
    public function handle($request, Closure $next)
    {
        $secret = $request->header('Authorization');

        if (!$secret) {
            return response()->json(['error' => 'Unauthorized - No token provided'], 401);
        }

        $acceptedSecrets = explode(',', env('ACCEPTED_SECRETS'));

        if (!in_array($secret, $acceptedSecrets)) {
            return response()->json(['error' => 'Unauthorized - Invalid token'], 401);
        }

        return $next($request);
    }
}