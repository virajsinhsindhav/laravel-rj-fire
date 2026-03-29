<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class contactUs extends Mailable
{
    use Queueable, SerializesModels;

    protected $all_input;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($all_input)
    {
        $this->all_input = $all_input;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.contact')->with([
                        'name' => $this->all_input['name'],
                        'sender_email' => $this->all_input['sender_email'],
                        'phone' => $this->all_input['phone'],
                        'message' => $this->all_input['message'],
                    ]);;
    }
}
