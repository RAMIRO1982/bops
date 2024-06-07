<?php

namespace App\Livewire;

use App\Models\Chat;
use Livewire\Component;

class ChatList extends Component
{
    public function selectChat($chatId): void
    {
        $this->dispatch('chat-selected', $chatId)->to(\App\Livewire\ChatBox::class);
    }

    public function render()
    {
        $chats = Chat::with([
                'messages',
                'users' => function ($users) {
                    $users->with('position', 'company');
                }
            ])
            ->whereHas('users', function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->has('messages')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('livewire.chat-list', compact('chats'));
    }
}
