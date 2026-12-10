<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        // Redirect unauthenticated visitors.
        if (!$request->user()) {
            return redirect()->route('admin.login');
        }

        // Deny access to non-administrator accounts.
        if (!$request->user()->is_admin) {
            abort(403, 'Administrator access required.');
        }

        $response = $next($request);

        // Prevent caching of administrative information.
        $response->headers->set(
            'Cache-Control',
            'no-store, private'
        );

        return $response;
    }
}
