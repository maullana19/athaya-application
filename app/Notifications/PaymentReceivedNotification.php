<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public $bill;
    public $payment;

    public function __construct($bill, $payment)
    {
        $this->bill = $bill;
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    // NOTIFIKASI YANG DIKIRIM KE USER JIKA DIA PEMBAYARANNYA TELAH DITERIMA OLEH ADMIN!
    public function toDatabase($notifiable)
    {
        $shortIdBill = substr(strrchr($this->bill->id, '-'), 1);

        return [
            'title' => 'Pembayaran Diterima',
            'message' => 'Pembayaran untuk tagihan ID-' . strtoupper($shortIdBill) . ' telah diterima. Terima kasih.',
            'bill_id' => $this->bill->id,
            'amount' => $this->bill->amount,
        ];
    }

    public function toArray($notifiable): array
    {
        return [
            'bill_id' => $this->bill->id,
            'amount' => $this->bill->amount,
        ];
    }
}
