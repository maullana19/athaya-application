<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSendNotification extends Notification
{
    use Queueable;

    public $payment;
    public $bill;

    public function __construct($payment, $bill)
    {
        $this->payment = $payment;
        $this->bill = $bill;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }


    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Pembayaran ID-' . $this->payment->id .
                ' untuk tagihan ' . $this->bill->id .
                ' telah dikirim. Segera verifikasi!',
            'amount' => $this->payment->amount,
            'status' => $this->payment->status,
        ];
    }

    public function toArray($notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'bill_id' => $this->bill->id,
            'amount' => $this->payment->amount,
            'status' => $this->payment->status,
        ];
    }
}
