<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CookieController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'preferences' => 'required|array',
            'timestamp' => 'required|string'
        ]);

        // Créer un cookie qui expire dans 1 an
        $cookie = cookie()->make(
            'cookie_consent',
            json_encode($validated),
            60 * 24 * 365 // 1 an en minutes
        );

        // Enregistrer dans la base de données
        DB::table('cookie_consents')->insert([
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
            'consent_type' => $validated['type'],
            'preferences' => json_encode($validated['preferences']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()
            ->json(['message' => 'Préférences enregistrées'])
            ->withCookie($cookie);
    }
}
