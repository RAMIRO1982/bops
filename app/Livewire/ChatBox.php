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

    public $chat = null;

    public $chatMessageId = null;

    public $perPage = 10;

    public $autoScroll = true;

    public function getListeners(): array
    {
        return [
            'echo-private:App.Models.User.'.\Auth::user()->id.',ChatMessageEvent' => '$refresh',
        ];
    }

    public function setChatMessages(): \Illuminate\Contracts\Pagination\CursorPaginator
    {
        return ChatMessage::with('user')
            ->where('chat_id', $this->chat->id)
            ->when($this->chatMessageId, function ($query) {
                $query->where('id', '>=', $this->chatMessageId);
                $this->perPage = $this->chat->messages()->where('id', '>=', $this->chatMessageId)->count();
            })
            ->orderBy('created_at', 'desc')
            ->cursorPaginate($this->perPage);
    }

    #[On('chat-selected')]
    public function loadChat($chatId): void
    {
        $this->reset('perPage', 'autoScroll', 'chatMessageId');
        $this->chat = Chat::with(['messages', 'users' => ['position', 'department', 'company']])->find($chatId);
        $this->dispatch('chat-scroll-to-bottom');
    }

    #[On('show-chat-message')]
    public function showChatMessage($messageId): void
    {
        $this->reset('perPage');
        $this->chatMessageId = $messageId;
        $this->chat = ChatMessage::find($messageId)->chat;
        $this->autoScroll = false;
        $this->dispatch('chat-scroll-to-top');
    }

    public function sendMessage(): void
    {
        if (empty($this->newMessage)) {
            return;
        }

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => $this->chat->id,
            'message' => $this->newMessage,
        ]);

        $this->reset('newMessage', 'chatMessageId', 'autoScroll');
        $this->dispatch('chat-scroll-to-bottom');
    }

    public function render()
    {
        if (isset($this->chat)) {
            $messages = $this->setChatMessages();
        }

        return view('livewire.chat_box', [
            'messages' => $messages ?? new Collection,
        ]);
    }

    public function loadMore(): void
    {
        $this->autoScroll = false;
        $this->chatMessageId = null;
        $this->perPage += 10;
    }
}
