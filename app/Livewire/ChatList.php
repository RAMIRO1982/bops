<?php

namespace App\Livewire;

use App\Models\Chat;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatList extends Component
{
    public $chats = [];

    public function mount(): void
    {
        $this->setChats();
    }

    public function getListeners(): array
    {
        return [
            "echo-private:App.Models.User." . \Auth::user()->id .",ChatMessageEvent" => 'setChats',
        ];
    }

    #[On('select-chat')]
    public function selectChat($id): void
    {
        $this->dispatch('chat-selected', $id)->to(ChatBox::class);
        $this->dispatch('hide-loading');
    }

    public function setChats(): void
    {
        $this->chats = Chat::with([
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
    }

    public function render()
    {
        return view('livewire.chat-list');
    }
}
