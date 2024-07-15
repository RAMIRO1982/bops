<?php

namespace App\Observers;

use App\Models\ChatMessage;

class ChatMessageObserver
{
    public function created(ChatMessage $chatMessage): void
    {
        $chatMessage->chat->touch();
    }
}
