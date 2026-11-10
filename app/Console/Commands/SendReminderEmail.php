<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Mail\SendReminder;
use Illuminate\Console\Command;
use App\Models\BDMailaingTdsStore;
use Illuminate\Support\Facades\Mail;

class SendReminderEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:reminder-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer de courriel de rappel avant la date de la prochaine session';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $lastEmail = BDMailaingTdsStore::orderBy('created_at', 'DESC')->first();

        if ($lastEmail) {
            $dateAjout = $lastEmail->created_at;
            $nextSessionDate = Carbon::parse($dateAjout)->addMonth(3);
            $reminderDate = $nextSessionDate->subDays(3);

            if (Carbon::now()->greaterThanOrEqualTo($reminderDate) && Carbon::now()->lessThan($nextSessionDate)) {
                $adminEmail = User::where('role', 'admin')->first()->email;
                Mail::to($adminEmail)->send(new SendReminder($nextSessionDate));
            }
        }
    }
}
