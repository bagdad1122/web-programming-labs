<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckForumAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->header('X-Forum-Role');

        if ($request->isMethod('post') && ! in_array($role, ['user', 'admin'], true)) {
            return response()->json([
                'status' => 'access_denied',
                'message' => 'Only registered users and administrators can create topics.',
            ], 403);
        }

        $response = $next($request);

        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
