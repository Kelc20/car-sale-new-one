<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdviceReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $userQuestion;
    public $adminReply;

    public function __construct($userName, $userQuestion, $adminReply)
    {
        $this->userName = $userName;
        $this->userQuestion = $userQuestion;
        $this->adminReply = $adminReply;
    }

    public function build()
    {
        return $this->subject('Response to Your Advice Request')
                    ->view('emails.advice-reply');
    }
}
