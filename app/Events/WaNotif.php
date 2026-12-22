<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WaNotif
{
    use Dispatchable, SerializesModels;

    public string $nomor;
    public string $pesan;

    public function __construct(string $nomor, string $pesan)
    {
        $wa = preg_replace('/[^0-9]/', '', $nomor);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        $this->nomor = $wa;
        $this->pesan = $pesan;
    }
}
