<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordCodeSend extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    /** 
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: config('app.name') . ' - Forgot Password Code',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.forgot_password_code_send_mail', // Use the correct view path without .blade.php
            with: [
                'mailInfo' => $this->data, // Pass the mail data to the view
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    // mail send for forgot password
    public function build()
    {
        return $this->view('emails.forgot_password_code_send_mail') // Use the correct view path
        ->with(['mailInfo' => $this->data]) // Pass the data to the view
            ->subject('Registration process successfully completed');
    }
}
