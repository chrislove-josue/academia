<?php

namespace App\Http\Controllers\Admin;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Models\SessionOuverte;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\SheduleOfSessionsOpen;
use App\Mail\SendMailForTrainingProgramms;

class CalendarSessionOuverteController extends Controller
{
    public function index(){
        return view('dashboard.sessions-ouvertes.calendar.index');
    }

    public function generate(){
        return view('dashboard.sessions-ouvertes.calendar.generate');
    }
    public function sendMail(){
        $programs = SheduleOfSessionsOpen::all();

        return view('dashboard.sessions-ouvertes.calendar.send-mail', compact('programs'));
    }

    public function mailSended(Request $request){
        $request->validate([
            'label' => 'required',
            'object' => 'required',
        ]);

        $program = SheduleOfSessionsOpen::findOrfail($request->label);
        $shedules = SessionOuverte::where('date_debut', '>=' , $program->start_date)->where('date_fin', '<=' , $program->end_date)->get();

        $full_expediteur = $request->to;
        $expediteur = explode(',',$full_expediteur);

        $newsletters = Newsletter::where('statut', 'actif')->get();

        if ($request->news) {
            foreach ($newsletters as $newsletter) {
                Mail::to($newsletter->email)->send(new SendMailForTrainingProgramms($program, $shedules, $request->object, $request->label_message));
            }
        }

        for ($i = 0; $i < count($expediteur); $i++) {
            Mail::to(trim($expediteur[$i]))->send(new SendMailForTrainingProgramms($program, $shedules, $request->object, $request->label_message));
        }

        flashy()->success('Programme envoyé avec succès');

        // return redirect()->route('root_admin_calendrier_session_ouverte');
        return redirect()->back();
    }

    public function program(){
        $program = SheduleOfSessionsOpen::where('token', $_GET['p'])->first();

        $shedules = SessionOuverte::where('date_debut', '>=' , $program->start_date)->where('date_fin', '<=' , $program->end_date)->get();

        return view('site-public.training-programme.program', compact('program', 'shedules'));
    }

    public function delete(Request $request){

        $calendar = SheduleOfSessionsOpen::findOrFail($request->test);

        $calendar->delete();

        flashy()->error('Calendrier #' . $request->test . ' supprimée avec succès');

        return redirect()->route('root_admin_calendrier_session_ouverte');
    }

    public function update(request $request){
        $request->validate([
            'nom' => 'required',
            'date_debut' => 'required',
            'date_fin' => 'required',

        ]);

        SheduleOfSessionsOpen::findOrfail($request->id)->update([
            'label' => $request->nom,
            'start_date' => $request->date_debut,
            'end_date' => $request->date_fin
        ]);

        flashy()->success('Programme modifié avec succès');

        return redirect()->back();
    }

}
