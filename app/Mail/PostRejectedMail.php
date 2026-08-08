<?php
// app/Mail/PostRejectedMail.php

namespace App\Mail;

use App\Models\VehicleAd;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(VehicleAd $post, $reason = null)
    {
        $this->post = $post;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Vehicle Post Has Been Rejected',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.post-rejected',
        );
    }
}