<?php

namespace App\Livewire;

use Livewire\Component;

class ChatCounter extends Component
{
    public $unreadMessages = 0;

    public function showMessages(): void
    {
        $this->redirect(route('chat.index'));
    }

    public function render()
    {
        if (\Auth::check()) {
            $this->unreadMessages = \Auth::user()->unreadMessages()->count();
        }

        return view('livewire.chat-counter');
    }
}
