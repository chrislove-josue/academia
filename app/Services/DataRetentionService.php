<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DataRetentionService
{
    public function purgeOldData()
    {
        DB::table('page_visits')
            ->where('created_at', '<', now()->subMonths(6))
            ->delete();
        
        DB::table('cookie_consents')
            ->where('updated_at', '<', now()->subYears(1))
            ->delete();
    }

    public function anonymizeData($userId = null)
    {
        $query = DB::table('page_visits');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        $query->update([
            'ip_address' => DB::raw('MD5(COALESCE(ip_address, "anonymous"))'),
            'user_preferences' => null
        ]);
    }
    
    //Droit a l'oubli
    
    public function deleteUserData($userId)
    {
        DB::table('page_visits')->where('user_id', $userId)->delete();
        DB::table('cookie_consents')->where('user_id', $userId)->delete();
    }
}