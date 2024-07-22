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
    public $chatMessageId = null;
    public $perPage = 10;
    public $autoScroll = true;

    public function mount($chatId = null, $chatMessageId = null): void
    {
        $this->chatId = $chatId;
        $this->chatMessageId = $chatMessageId;
    }

    #[On('chat-selected')]
    public function loadChat($chatId): void
    {
        $this->chatId = $chatId;
        $this->chatMessageId = null;
        $this->perPage = 10;
        $this->autoScroll = true;
        $this->dispatch('chat-scroll-to-bottom');
    }

    #[On('show-chat-message')]
    public function showChatMessage($messageId): void
    {
        $this->chatMessageId = $messageId;
        $this->chatId = ChatMessage::find($messageId)->chat_id;
        $this->perPage = 10;
        $this->autoScroll = false;
        $this->dispatch('chat-scroll-to-top');
    }

    public function sendMessage(): void
    {
        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => $this->chatId,
            'message' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->chatMessageId = null;
        $this->autoScroll = true;
        $this->dispatch('chat-scroll-to-bottom');
    }

    public function render()
    {
        if (isset($this->chatId)) {
            $chat = Chat::with(['messages', 'users' => ['position', 'department', 'company']])->find($this->chatId);
            $messages = ChatMessage::with('user')
                ->where('chat_id', $this->chatId)
                ->when($this->chatMessageId, function ($query) use ($chat) {
                    $query->where('id', '>=', $this->chatMessageId);
                    $this->perPage = $chat->messages()->where('id', '>=', $this->chatMessageId)->count();
                })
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
        $this->autoScroll = false;
        $this->chatMessageId = null;
        $this->perPage += 10;
    }
}
