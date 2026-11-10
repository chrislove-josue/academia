<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendCampagneMailTDSStore extends Mailable
{
    use Queueable, SerializesModels;
    public $slogan;
    public $description;
    public $object;
    public $list_of_recepteur;
    public $store_mail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($slogan,$description, $object, $list_of_recepteur,$store_mail)
    {
        $this->slogan = $slogan;
        $this->description = $description;
        $this->object = $object;
        $this->list_of_recepteur = $list_of_recepteur;
        $this->store_mail = $store_mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */

    public function build()
    {
        return $this->view('emails.sendcampagnemailStore')
                    ->with([
                        'store_mail' => $this->store_mail,
                        'slogan' => $this->slogan,
                        'description' => $this->description,
                        'list_of_recepteur' => $this->list_of_recepteur,
                    ]);
    }
}
