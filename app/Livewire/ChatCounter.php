<?php

namespace App\Livewire;

use Livewire\Component;

class ChatCounter extends Component
{
    public $unreadMessages = 0;

    public function getListeners(): array
    {
        return [
            "echo-private:App.Models.User." . \Auth::user()->id .",ChatMessageEvent" => 'updateUnreadChatMessagesCount',
        ];
    }

    public function updateUnreadChatMessagesCount(): void
    {
        $this->unreadMessages = \Auth::user()->unreadMessages()->count();
    }

    public function render()
    {
        if (\Auth::check()) {
            $this->updateUnreadChatMessagesCount();
        }

        return view('livewire.chat-counter');
    }
}
