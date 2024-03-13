<?php

namespace App\Livewire;

use App\Models\SupplierRequest;
use App\Notifications\SentSupplierRequest;
use Livewire\Component;

class ShowNotification extends Component
{
    public $unreadNotifications;

    public function mount(): void
    {
        $this->updateUnreadNotifications();
    }

    public function updateUnreadNotifications(): void
    {
        $this->unreadNotifications = 0;
        
        if (\Auth::check()) {
            $this->unreadNotifications = \Auth::user()->unreadNotifications()->where('type',
                SentSupplierRequest::class)->count();
        }
    }

    public function markAsRead(): void
    {
        if (\Auth::check()) {
            \Auth::user()->unreadNotifications()->where('type',
                SentSupplierRequest::class)->update(['read_at' => now()]);
        }

        $this->unreadNotifications = 0;
    }

    public function render()
    {
        return view('livewire.show-notification');
    }
}
