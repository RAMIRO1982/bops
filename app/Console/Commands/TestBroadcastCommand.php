<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\TestEvent;
use Log;

class TestBroadcastCommand extends Command
{
    protected $signature = 'broadcast:test';
    protected $description = 'Test broadcasting an event';

    public function handle()
    {
        try {
            event(new TestEvent('Hello from Command'));
            Log::info('TestEvent emitted successfully from Command.');
        } catch (\Exception $e) {
            Log::error('Error emitting TestEvent from Command: ' . $e->getMessage());
        }
    }
}

