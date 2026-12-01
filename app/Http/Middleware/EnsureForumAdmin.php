<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureForumAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user ||
            $user->status !== 'active' ||
            $user->role?->title !== 'Admin' ||
            ! $user->admin()->exists()) {
            return response()->json([
                'status' => 'access_denied',
            ], 403);
        }

        return $next($request);
    }
}
