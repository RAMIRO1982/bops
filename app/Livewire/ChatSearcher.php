<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use Illuminate\Support\Str;
use Livewire\Component;

class ChatSearcher extends Component
{
    public $inputSearch;
    public $messages = [];

    public function clearMessages(): void
    {
        $this->inputSearch = '';
        $this->messages = [];
    }

    public function setMessage($id = null): void
    {
        $this->clearMessages();
        $this->dispatch('show-chat-message', $id);
    }

    public function search(): void
    {
        if ($this->inputSearch == '') {
            $this->clearMessages();
            return;
        }

        $this->messages = ChatMessage::with('chat.users')
            ->where('message', 'like', "%{$this->inputSearch}%")
            ->whereHas('chat.users', function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->orderBy('created_at', 'asc')
            ->limit(50)
            ->get();
    }

    public function render()
    {
        return view('livewire.chat-searcher');
    }
}
