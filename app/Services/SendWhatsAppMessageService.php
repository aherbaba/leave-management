<?php

namespace App\Services;

class SendWhatsAppMessageService
{
    public function send($number, $message)
    {
        $token = config('services.whatsapp.token');

        $formattedPhoneNumber = '91' . preg_replace('/[^0-9]/', '', $number);
        $message = urlencode($message);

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
            return false;
        }
        // \Log::info('WA Sending To: ' . $formattedPhoneNumber);
        // \Log::info('WA Message: ' . $message);
        // \Log::info('WA URL: ' . $apiUrl);
        \Log::info('WhatsApp API Response: ' . $response);
        return $response;
    }
}
