<?php

namespace App\Http\Livewire;

use App\Models\SessionOuverte;
use App\Models\SheduleOfSessionsOpen;
use Livewire\Component;

class GenerateSheduleOfSessionsOpen extends Component
{
    public $label, $label_2, $start_date, $end_date;
    public $shedules, $program;

    public function showProgram(){
        $this->validate([
            'label' => 'required',
        ]);
        if ($this->label == "other") {
            $this->validate([
                'label_2' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
        }

        $this->program = SheduleOfSessionsOpen::find($this->label);
        if ($this->program) {
            $start = $this->program->start_date;
            $end = $this->program->end_date;
        }else {
            $start = $this->start_date;
            $end = $this->end_date;
        }
        $this->shedules = SessionOuverte::where('date_debut', '>=' , $start)->where('date_fin', '<=' , $end)->get();
    }

    public function generate(){
        $token = generate_token(100);

        while (SheduleOfSessionsOpen::where('token', $token)->exists()) {
            $token = generate_token(100);
        }
        $this->program = SheduleOfSessionsOpen::create([
            'label' => $this->label_2,
            'token' => $token,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date
        ]);
        $this->shedules = SessionOuverte::where('date_debut', '>=' , $this->start_date)->where('date_fin', '<=' , $this->end_date)->get();

        session()->flash('message', 'Gérérer avec succès');
        return $this->shedules;
        // dd('1');
    }

    public function render()
    {
        return view('livewire.session-open.calendar.generate', [
            'programs' => SheduleOfSessionsOpen::all(),
            'program' => $this->program
        ]);
    }
}
