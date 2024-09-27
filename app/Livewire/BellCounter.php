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
            "echo-private:App.Models.User.1,Illuminate\\Notifications\\Events\\BroadcastNotificationCreated" => 'show2',
        ];
    }

    public function updateUnreadNotificationsCount(): void
    {
        $this->unreadNotifications = \Auth::user()->notifications()->whereNull('read_at')->count();
    }

    public function show2()
    {
        $this->dispatch('show-notifications')->to(ShowNotifications::class);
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
