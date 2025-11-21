<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiKeyIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(Request): (Response) $next
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('X-Authorization');

        if (! $header || ($header !== config('app.api_key'))) {
            throw new AuthenticationException(__('Please add a valid API Key'));
        }

        return $next($request);
    }
}
