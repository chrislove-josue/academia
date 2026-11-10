<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMailForTrainingProgramms extends Mailable
{
    use Queueable, SerializesModels;

    public $program, $shedules, $recipient, $object, $label_message, $newsletter;
    /**
     * Create a new label_message instance.
     *
     * @return void
     */
    public function __construct($program, $shedules, $object, $label_message)
    {
        $this->program = $program;
        $this->shedules = $shedules;
        $this->object = $object;
        $this->label_message = $label_message;
        // $this->file = $file;
    }

    /**
     * Build the label_message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('training@technodatasolutions.bj')->view('emails.send-mail-for-training-programms')
                    ->subject($this->object)
                    ->with([
                        'program' => $this->program,
                        'shedules' => $this->shedules,
                        'label_message' => $this->label_message,
                    ]);
    }
}
