<?php

namespace App\Listeners;

use App\Events\WaNotif;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class KirimNotif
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
    public function handle(WaNotif $event): void
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => [
                'target'      => $event->nomor,
                'message'     => $event->pesan,
                'countryCode' => '62',
            ],
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . config('services.fonnte.token'),
            ],
        ]);

        $response = curl_exec($curl);
        $error    = curl_error($curl);
        curl_close($curl);

        if ($error) {
            Log::error('Fonnte cURL error', [
                'nomor' => $event->nomor,
                'error' => $error,
            ]);
            return;
        }

        $decoded = json_decode($response, true);
        if (isset($decoded['status']) && $decoded['status'] === false) {
            Log::error('Fonnte gagal kirim pesan', [
                'nomor'    => $event->nomor,
                'response' => $response,
            ]);
        }
    }
}
