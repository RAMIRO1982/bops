<?php

namespace App\Livewire;

use App\Models\Chat;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatList extends Component
{
    #[On('select-chat')]
    public function selectChat($id): void
    {
        $this->dispatch('chat-selected', $id)->to(ChatBox::class);
        $this->dispatch('hide-loading');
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
