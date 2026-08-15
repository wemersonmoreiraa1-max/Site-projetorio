<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['error'=>'Unauthenticated'],401);
        }

        if ($user->role !== $role) {
            return response()->json(['error'=>'Acesso negado'],403);
        }

        return $next($request);
    }
}
