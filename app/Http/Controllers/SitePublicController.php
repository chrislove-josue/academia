<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SitePublicController extends Controller
{    
    public function index()
    {
        $last_formations = Formation::all()->take(4);
        $categories = Categorie::paginate(8);

        return view('site-public.index', compact('categories', 'last_formations'));
    }

    public function formations()
    {
        $categories = Categorie::all();

        return view('site-public.formation', compact('categories'));
    }

    public function detail_formations($categorie, $formation)
    {
        $formation = Formation::where('slug', $formation)->first();

        return view('site-public.detail-formation', compact('formation'));
    }

    public function devis()
    {
        $formations = Formation::all();
        $formation = null;

        return view('site-public.demande-devis', compact('formations', 'formation'));
    }

    public function devis_formation($slug_formation)
    {
        $formations = Formation::all();
        $formation = Formation::where('slug', $slug_formation)->first();

        return view('site-public.demande-devis', compact('formations', 'formation'));
    }

    public function delocalisation()
    {
        return view('site-public.demande-de-delocalisation');
    }

    public function charte_confidentialite()
    {
        return view('site-public.charte-politics.confidentialite');
    }

    public function conditions_generales()
    {
        return view('site-public.charte-politics.conditions-generales');
    }

    public function cookies()
    {
        return view('site-public.charte-politics.cookies');
    }

    public function sendPriceRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'formation_name' => 'required|string',
            'formation_details' => 'required|string',
        ]);

        $data = [
            'email' => $request->input('email'),
            'formation_name' => $request->input('formation_name'),
            'formation_details' => $request->input('formation_details'),
        ];

        // Send email logic
        Mail::send('emails.price_request', $data, function ($message) use ($data) {
            $message->to('fdako@technodatasolutions.bj')
                    ->subject('Demande de prix pour ' . $data['formation_name']);
        });

        return redirect()->back()->with('success', 'Votre demande a été envoyée avec succès.');
    }

}
