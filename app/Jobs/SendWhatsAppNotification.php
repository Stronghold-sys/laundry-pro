<?php

namespace App\Jobs;

use App\Services\FonnteService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $phone;
    protected $message;
    protected $orderId;
    protected $fileUrl;

    public function __construct($phone, $message, $orderId = null, $fileUrl = null)
    {
        $this->phone = $phone;
        $this->message = $message;
        $this->orderId = $orderId;
        $this->fileUrl = $fileUrl;
    }

    public function handle(FonnteService $fonnte)
    {
        $fonnte->send($this->phone, $this->message, $this->orderId, $this->fileUrl);
    }
}
