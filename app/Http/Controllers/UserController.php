<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function deconnexion(){
        Auth::logout();
        flashy()->error('Vous êtes maintenant déconnecté !');
        return redirect()->route('root_accueil_site');
    }

}
