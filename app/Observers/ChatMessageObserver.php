<?php

namespace App\Observers;

use App\Events\ChatMessageEvent;
use App\Models\ChatMessage;

class ChatMessageObserver
{
    public function created(ChatMessage $chatMessage): void
    {
        $chat = $chatMessage->chat;
        $chat->touch();

        event(new ChatMessageEvent($chat->getRecipient()->id));
    }

    public function updated(ChatMessage $chatMessage): void
    {
        if ($chatMessage->isDirty('read_at')) {
            $chat = $chatMessage->chat;

            event(new ChatMessageEvent($chat->getRecipient()->id));
        }
    }
}
