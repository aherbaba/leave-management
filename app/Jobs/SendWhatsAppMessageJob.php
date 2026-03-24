<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class SendWhatsAppMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $number;
    protected $message;

    /**
     * Create a new job instance.
     */
    public function __construct($number, $message)
    {
        $this->number = $number;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token = config('services.whatsapp.token');
        $formattedPhoneNumber = preg_replace('/[^0-9]/', '', $this->number);
        $message = urlencode($this->message);

        $apiUrl = "https://wapp.powerstext.in/http-tokenkeyapi.php"
            . "?authentic-key={$token}"
            . "&route=1"
            . "&number={$formattedPhoneNumber}"
            . "&message={$message}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            \Log::error('WhatsApp Curl Error: ' . $error);
        } else {
            \Log::info('WhatsApp API Response: ' . $response);
        }
    }
    
}
