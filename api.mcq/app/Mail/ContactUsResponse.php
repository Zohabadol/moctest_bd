<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUsResponse extends Mailable
{
    use SerializesModels;

    public $clientSubject;
    public $clientName;
    public $clientMessage;

    /**
     * Create a new message instance.
     *
     * @param string $clientName
     * @param string $clientMessage
     */
    public function __construct( $subject,$clientName, $clientMessage )
    {
        $this->clientSubject = $subject;
        $this->clientName = $clientName;
        $this->clientMessage = $clientMessage;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject( $this->clientSubject)
                    ->view('emails.contact_us_response')
                    ->cc('zanvisionlabs@gmail.com') 
                    ->with([
                        'clientName' => $this->clientName,
                        'clientMessage' => $this->clientMessage,
                    ]);
    }
}
