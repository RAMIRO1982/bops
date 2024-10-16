<?php

namespace App\Livewire;

use Livewire\Component;

class BellCounter extends Component
{
    public $unreadNotifications = 0;

    public function getListeners(): array
    {
        return [
            "echo-private:App.Models.User." . \Auth::user()->id .",SupplierRequestSuggestedEvent" => 'updateUnreadNotificationsCount',
        ];
    }

    public function updateUnreadNotificationsCount(): void
    {
        $this->unreadNotifications = \Auth::user()->notifications()->whereNull('read_at')->count();
    }

    public function render()
    {
        if (\Auth::check()) {
            $this->updateUnreadNotificationsCount();
        }

        return view('livewire.bell-counter');
    }
}
