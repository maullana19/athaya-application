<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewStudentNotification extends Notification
{
    use Queueable;

    public $student;
    public $bill;

    public function __construct($student, $bill)
    {
        $this->student = $student;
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

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Siswa Berhasil Ditambahkan.',
            'message' => "Siswa anda dengan nama {$this->student->name_student} berhasil didaftarkan.",
            'name_student' => $this->student->name_student,
            'bill_id' => $this->bill?->id,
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
