<?php

namespace App\Livewire;

use App\Notifications\SentSupplierRequest;
use Livewire\Component;

class ShowNotifications extends Component
{
    public $showModal = false;
    public $unreadNotifications;

    public function mount(): void
    {
        if (\Auth::check()) {
            $this->unreadNotifications = \Auth::user()->unreadNotifications()
                ->where('type', SentSupplierRequest::class)
                ->get();
        }
    }

    public function openModal(): void
    {
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function markAsRead(): void
    {
        if (\Auth::check()) {
            \Auth::user()->unreadNotifications()->where('type',
                SentSupplierRequest::class)->update(['read_at' => now()]);
        }

//        $this->unreadNotifications = 0;
    }

    public function render()
    {
        return view('livewire.show-notifications');
    }
}
