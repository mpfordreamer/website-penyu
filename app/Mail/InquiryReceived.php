<?php

namespace App\Mail;

use App\Models\Experience;
use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryReceived extends Mailable
{
    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: __('site.mail.subject', ['reference' => $this->inquiry->reference]),
        );
    }

    public function content(): Content
    {
        $experience = Experience::find($this->inquiry->experience_id);

        return new Content(view: 'mail.inquiry-received', with: [
            'experienceTitle' => $experience?->localized('title', $this->inquiry->locale) ?? '',
        ]);
    }
}
