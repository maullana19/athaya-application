<?php

namespace App\Listeners;

use App\Events\ManualPaymentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyAdminOfManualPayment
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ManualPaymentCreated $event): void
    {
        $payment = $event->manualPayment;

        Log::info("Pembayaran manual baru dibuat ID: {$payment->id}, Amount: {$payment->amount}");
    }
}
