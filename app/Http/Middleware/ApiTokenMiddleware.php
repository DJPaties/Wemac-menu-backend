<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
{
    $token = $request->bearerToken();
    if (!$token) {
        return response()->json(['message' => 'No API token provided'], 401);
    }

    $user = User::where('api_token', $token)->first();
    if (!$user) {
        return response()->json(['message' => 'Invalid API token'], 401);
    }

    // Attach user to request for stateless API
    $request->setUserResolver(function () use ($user) {
        return $user;
    });

    return $next($request);
}
}