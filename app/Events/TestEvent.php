<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TestEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct($message)
    {
        Log::info('Creating TestEvent with message: ' . $message);
        $this->message = $message;
        Log::info('TestEvent created with message: ' . $message);
    }

    public function broadcastOn(): array
    {
        Log::info('Attempting to broadcast TestEvent on channel: test-channel');
        return [
            new PresenceChannel('test-channel')
        ];
    }

    public function broadcastWith()
    {
        return ['message' => $this->message];
    }
}
