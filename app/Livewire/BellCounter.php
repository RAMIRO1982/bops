<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class BellCounter extends Component
{
    public $unreadNotifications = 0;

    public function getListeners(): array
    {
        return [
            "echo:private-App.Models.User." . auth()->user()->id . ",Illuminate\\Notifications\\Events\\BroadcastNotificationCreated" => 'updateUnreadNotificationsCount',
        ];
    }

    public function updateUnreadNotificationsCount($eventData = null): void
    {
        $this->unreadNotifications = \Auth::user()->notifications()->whereNull('read_at')->count();
    }

    #[On('show-notifications')]
    public function showNotifications(): void
    {
        $this->dispatch('show-notifications')->to(ShowNotifications::class);

        if (\Auth::check()) {
            \Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        }
    }

    public function render()
    {
        if (\Auth::check()) {
            $this->updateUnreadNotificationsCount();
        }

        return view('livewire.bell-counter');
    }
}
