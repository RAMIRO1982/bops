<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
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

    public function broadcastOn()
    {
        Log::info('Attempting to broadcast TestEvent on channel: test-channel');
        return new Channel('test-channel');
    }

    public function broadcastWith()
    {
        Log::info('Preparing to broadcast with payload: ' . json_encode(['message' => $this->message]));
        return ['message' => $this->message];
    }
}
