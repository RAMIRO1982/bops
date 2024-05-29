<?php

namespace App\Livewire;

use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ChatBox extends Component
{
    use withPagination;

    public $newMessage = '';
    public $chatId = null;
    public $perPage = 20;

    public function mount($chatId = null): void
    {
        $this->chatId = $chatId;
    }

    #[On('chat-selected')]
    public function loadChat($chatId): void
    {
        $this->chatId = $chatId;
        $this->dispatch('chat-message-sent');
    }

    public function sendMessage(): void
    {
        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => $this->chatId,
            'message' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->dispatch('chat-message-sent');
    }

    public function render()
    {
        if (isset($this->chatId)) {
            $chat = Chat::with('users')->find($this->chatId);
            $messages = ChatMessage::with('user')
                ->where('chat_id', $this->chatId)
                ->orderBy('created_at', 'desc')
                ->cursorPaginate($this->perPage);
        }

        return view('livewire.chat_box', [
            'chat' => $chat ?? null,
            'messages' => $messages ?? new Collection(),
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }
}
