<?php

namespace App\Mail;

use Illuminate\Support\Facades\URL;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PhonebillMailTemplate extends Mailable
{
    use Queueable, SerializesModels;

    public $email_content;
    public $red_email_title;
    public $email_subject;
    public $email_recipient;
    public $email_attachments;

    /**
     * Create a new message instance.
     */
    public function __construct($email_content, $red_email_title, $email_subject, $email_recipient, $email_attachments)
    {
        $this->email_content = $email_content;
        $this->email_subject = $email_subject;
        $this->red_email_title = $red_email_title;
        $this->email_recipient = $email_recipient;
        $this->email_attachments = $email_attachments;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->email_subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.email_template',
            with: [
                'email_content' => $this->email_content,
                'red_email_title' => $this->red_email_title,
                'email_subject' => $this->email_subject,
                'email_recipient' => $this->email_recipient,
                'email_attachments' => $this->email_attachments,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachmentsArray = [];

        foreach ($this->email_attachments as $attachment) {
            $attachmentsArray[] = $this->attach($attachment['path'], [
                'as' => $attachment['name'],
                'mime' => $attachment['mime'],
            ]);
        }

        return $attachmentsArray;
    }
}
