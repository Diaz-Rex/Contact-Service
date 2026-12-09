<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorityChecker
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $segments = explode('/', trim($request->route()->uri(), '/'));
        $section = str_replace('-', '_', $segments[0]);
        $links = [$section];

        if ($section === 'superadmin' && isset($segments[1])) {
            $links[] = str_replace('-', '_', $segments[1]);
        }

        // A module must have a fixed route prefix that matches a link in Authority.
        foreach ($links as $link) {
            abort_unless(preg_match('/^[a-z][a-z0-9_]*$/D', $link) === 1, 403);
        }

        abort_unless($user?->active && $user->hasAuthorities(array_unique($links)), 403);

        return $next($request);
    }
}
