<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Categorie;
use App\Models\Formation;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Models\SessionOuverte;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class HomeAdminController extends Controller
{
    protected $cacheTimeout = 3600; // 1 heure

    public function index()
    {

        $formations = Formation::all();
        $categories = Categorie::all();
        $newsletters = Newsletter::all();
        $sessions = SessionOuverte::all();

        $stats = Cache::remember('analytics_dashboard', $this->cacheTimeout, function () {
            return [
                'total_visitors' => $this->getTotalVisitors(),
                'consent_stats' => $this->getConsentStats(),
                'most_visited_pages' => $this->getMostVisitedPages(),
                'average_time_spent' => $this->getAverageTimeSpent(),
                'visits_by_day' => $this->getVisitsByDay(),
            ];
        });

        $currentVisitors = DB::table('page_visits')
            ->where('created_at', '>=', Carbon::now()->subMinutes(5))
            ->distinct('session_id')
            ->count();

        $popularPages = $this->getMostVisitedPages();

        $visitorsByHour = DB::table('page_visits')
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('count(distinct session_id) as visitors')
            )
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'currentVisitors',
            'popularPages',
            'visitorsByHour',
            'formations',
            'categories',
            'newsletters',
            'sessions'
        ));
    }

    public function verification()
    {
        return view('/verification-auth');
    }

    private function getTotalVisitors()
    {
        return DB::table('page_visits')
            ->distinct('session_id')
            ->count('session_id');
    }

    private function getConsentStats()
    {
        return DB::table('cookie_consents')
            ->select('consent_type', DB::raw('count(*) as total'))
            ->groupBy('consent_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->consent_type => $item->total];
            });
    }

    private function getMostVisitedPages()
    {
        return DB::table('page_visits')
            ->select(
                'url',
                'page_title',
                DB::raw('count(*) as visits'),
                DB::raw('avg(time_spent) as avg_time')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('url', 'page_title')
            ->orderByDesc('visits')
            ->limit(10)
            ->get()
            ->map(function ($page) {
                $page->avg_time = $page->avg_time ? round($page->avg_time / 60, 1) : 0;
                return $page;
            });
    }
    
    private function getAverageTimeSpent()
    {
        return DB::table('page_visits')
            ->whereNotNull('time_spent')
            ->where('time_spent', '>', 0)
            ->where('time_spent', '<', 3600) // Exclure les sessions très longues (>1h)
            ->avg('time_spent');
    }

    private function getVisitsByDay()
    {
        return DB::table('page_visits')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(distinct session_id) as visitors'),
                DB::raw('count(*) as pageviews')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
