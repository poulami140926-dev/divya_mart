<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('seller');

        abort_unless(
            $user && ! $user->is_admin && $user->seller?->status === 'approved',
            403
        );

        return $next($request);
    }
}
