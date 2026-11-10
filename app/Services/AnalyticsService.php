<?php

// app/Services/AnalyticsService.php
namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class AnalyticsService
{
    public function trackPageVisit($request)
    {
        // Vérification du consentement
        $consent = json_decode($request->cookie('cookie_consent'), true);
        if (!isset($consent['preferences']['analytics']) || !$consent['preferences']['analytics']) {
            return;
        }

        $cacheKey = 'visit_' . session()->getId() . '_' . date('Y-m-d_H');

        if (!Cache::has($cacheKey)) {
            DB::table('page_visits')->insert([
                'session_id' => session()->getId(),
                'user_id' => auth()->id(),
                'url' => $request->fullUrl(),
                'page_title' => $this->getPageTitle($request),
                'referrer' => $request->header('referer'),
                'user_preferences' => json_encode([
                    'device' => $request->userAgent(),
                    'language' => $request->getPreferredLanguage(),
                    'screen' => $request->header('sec-ch-viewport-width', 'unknown')
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Cache::put($cacheKey, true, now()->addHour());
        }

        // Calculer le temps passé sur la page précédente
        $lastVisit = DB::table('page_visits')
            ->where('session_id', session()->getId())
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastVisit) {
            DB::table('page_visits')
                ->where('id', $lastVisit->id)
                ->update([
                    'time_spent' => Carbon::parse($lastVisit->created_at)->diffInSeconds(now())
                ]);
        }

        // Enregistrer la nouvelle visite
        DB::table('page_visits')->insert([
            'session_id' => session()->getId(),
            'user_id' => auth()->id(),
            'url' => $request->fullUrl(),
            'page_title' => $this->getPageTitle($request),
            'referrer' => $request->header('referer'),
            'user_preferences' => json_encode([
                'device' => $request->userAgent(),
                'language' => $request->getPreferredLanguage(),
                'screen' => $request->header('sec-ch-viewport-width', 'unknown')
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    private function getPageTitle($request)
    {
        // Logique pour extraire le titre de la page
        $routeName = $request->route() ? $request->route()->getName() : null;
        $segments = $request->segments();
        return $routeName ?? (end($segments) ?: 'Homepage');
    }
}
