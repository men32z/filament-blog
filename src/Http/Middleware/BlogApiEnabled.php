<?php

namespace YourVendor\FilamentBlog\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use YourVendor\FilamentBlog\Settings\BlogSettings;

/**
 * Middleware that rejects API requests when the blog API has been disabled
 * via the Filament settings page.
 *
 * Registered automatically on all /api/blog/* routes.
 */
class BlogApiEnabled
{
    public function __construct(protected BlogSettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->settings->api_enabled) {
            return response()->json([
                'message' => 'The Blog API is currently disabled.',
            ], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        return $next($request);
    }
}
