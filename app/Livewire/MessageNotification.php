<?php

namespace App\Livewire;

use Livewire\Component;

class MessageNotification extends Component
{
    public $unreadMessages = 0;

    public function showMessages(): void
    {
        $this->dispatch('show-messages')->to(ShowMessages::class);

        if (\Auth::check()) {
            \Auth::user()->unreadMessages()->update(['read_at' => now()]);
        }
    }

    public function render()
    {
        if (\Auth::check()) {
            $this->unreadMessages = \Auth::user()->unreadMessages()->count();
        }

        return view('livewire.message_notification');
    }
}
