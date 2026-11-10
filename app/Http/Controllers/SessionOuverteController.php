<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SessionOuverte;
use Illuminate\Support\Facades\Mail;
use App\Models\InscriptionSessionOuverte;
use App\Mail\SendMailFormateurSessionOuverte;
use App\Mail\SendMailParticipantSessionOuverte;

class SessionOuverteController extends Controller
{
    public function index()
    {
        $session_ouvertes_en_cours = SessionOuverte::where('statut', 'en cours')->orderBy('created_at', 'DESC')->paginate(8);
        $session_ouvertes_termine = SessionOuverte::where('statut', 'terminer')->paginate(8);
        return view('site-public.sessions-ouvertes.session-ouverte', compact('session_ouvertes_en_cours', 'session_ouvertes_termine'));
    }

    public function show($id, $formation){
        $session_ouverte = SessionOuverte::findOrfail($id);

        return view('site-public.sessions-ouvertes.show-session-ouverte', compact('session_ouverte'));
    }

    public function create_inscription($id, $formation){
        $session_ouverte = SessionOuverte::findOrfail($id);

        return view('site-public.sessions-ouvertes.create-inscription-session-ouverte', compact('session_ouverte'));
    }

    public function store_inscription(Request $request, $id, $formation)
    {
        // Form validation
        $this->validate($request, [
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:inscription_session_ouvertes,email,except,id',
            'telephone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:8|integer',
            'pays' => 'required',
            'ville' => 'required',
            'code_postal' => 'required',
            'profession' => 'required',
            'civilite' => 'required',
        ]);

        $session = SessionOuverte::findOrfail($id);

        if ($session->statut == "terminer") {

            flashy()->error('Impossible de s\'inscire à la session #' . $id );

        }else{

            $data = InscriptionSessionOuverte::create([
                'nom' => request('nom'),
                'prenom' => request('prenom'),
                'email' => request('email'),
                'telephone' => request('telephone'),
                'pays' => request('pays'),
                'ville' => request('ville'),
                'code_postal' => request('code_postal'),
                'profession' => request('profession'),
                'civilite' => request('civilite'),
                'session_ouverte_id' => $id,
            ]);

            Mail::to($data->email)->send(new SendMailParticipantSessionOuverte($data, $id, $formation));

            Mail::to('fdako@technodatasolutions.bj')->send(new SendMailFormateurSessionOuverte($data, $id, $formation));

            flashy()->success('Inscription  la session #'.$id.' envoyée avec succès');
        }

        return redirect()->route('root_show_session_ouverte', [$id, $formation]);
    }
}
