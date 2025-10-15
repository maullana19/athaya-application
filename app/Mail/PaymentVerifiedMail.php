<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ManualPayment;

class PaymentVerifiedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $manualPayment;

    /**
     * Create a new message instance.
     */
    public function __construct(ManualPayment $manualPayment)
    {
        $this->manualPayment = $manualPayment;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembayaran Diterima - Paud Athaya',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'user.payment.email.payment_verified',
            with: [
                'manualPayment' => $this->manualPayment,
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
}
