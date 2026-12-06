<?php
// app/Mail/ConnectMessageConfirmation.php

namespace App\Mail;

use App\Models\ConnectMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Confirmation to the visitor after a Contact or Report a concern submission.
 * Only safe details are repeated (reference, topic, date) — never the message itself, so a mistyped
 * address does not expose what was written. Replies go to the Bahali Connect inbox.
 */
class ConnectMessageConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    /** @param string $subjectLabel Contact: topic label from the CMS · Report: type of concern. */
    public function __construct(public ConnectMessage $item, public string $subjectLabel) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ($this->isReport() ? 'We received your concern' : 'We received your message')
                . ' (#' . $this->item->id . ') — Bahali Connect',
            replyTo: [new Address((string) config('mail.connect_inbox', 'contact@bahali.org'), 'Bahali Connect')],
        );
    }

    public function content(): Content
    {
        $report = $this->isReport();

        return new Content(
            view: 'emails.connect.confirmation',
            text: 'emails.connect.confirmation-text',
            with: [
                'report'     => $report,
                'eyebrow'    => $report ? 'Concern received' : 'Message received',
                'heading'    => $report ? 'Thank you for telling us' : 'Thank you for contacting us',
                'preheader'  => 'Reference #' . $this->item->id . '. A member of the Bahali Connect team will reply to this email address.',
                'intro'      => $report
                    ? [
                        'We have received the concern you reported on Bahali Connect. Our team reviews every report carefully.',
                        'You asked for a reply, so we will write to you at this email address once we have looked into it.',
                    ]
                    : [
                        'We have received your message. A member of the Bahali Connect team reads every message and will reply to you at this email address.',
                    ],
                'rows'       => [
                    ['label' => 'Reference', 'value' => '#' . $this->item->id],
                    ['label' => $report ? 'Type of concern' : 'Topic', 'value' => $this->subjectLabel],
                    ['label' => 'Received', 'value' => $this->item->created_at?->format('F j, Y') ?? now()->format('F j, Y')],
                ],
                'urgentUrl'  => url('/urgent-help'),
                'inbox'      => (string) config('mail.connect_inbox', 'contact@bahali.org'),
            ],
        );
    }

    private function isReport(): bool
    {
        return $this->item->kind === 'report';
    }
}
