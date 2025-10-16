<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBillNotification extends Notification
{
    use Queueable;

    public $bill;

    public function __construct($bill)
    {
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
        $shortIdBill = substr(strrchr($this->bill->id, '-'), 1);

        return [
            'title' => 'Tagihan Baru',
            'message' => "Tagihan untuk siswa anda telah terbit. Dengan ID:" . strtoupper($shortIdBill),
            'bill_id' => $this->bill->id,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
