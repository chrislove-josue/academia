<?php

namespace App\Http\Livewire;

use App\Models\SheduleOfSessionsOpen as ModelsSheduleOfSessionsOpen;
use Livewire\Component;

class SheduleOfSessionsOpen extends Component
{
    public function render()
    {
        return view('livewire.session-open.calendar.index',[
            'programs' => ModelsSheduleOfSessionsOpen::all(),
        ]);
    }
}
