<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Society;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('token');

        $society = Society::where('login_tokens', $token)->first();

        if (!$society || !$token) {
            return response()->json([
                "message" => "Unauthorized user"
            ], 401);
        }

        $request->merge(['society' => $society]);
        return $next($request);
    }
}