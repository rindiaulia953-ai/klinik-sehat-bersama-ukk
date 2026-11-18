<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user->is_active) {
            $user->tokens()->delete();

            return response()->json(['message' => 'Akun tidak aktif.'], 401);
        }

        return $next($request);
    }
}
