<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AnalyticsService;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisits
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function handle($request, Closure $next)
    {
        $response = $next($request);
        
        // Ne pas tracker les assets, API calls, etc.
        if (!$request->is('api/*') && 
            !$request->is('_debugbar/*') && 
            $request->method() === 'GET') {
            $this->analyticsService->trackPageVisit($request);
        }
        
        return $response;
    }
}