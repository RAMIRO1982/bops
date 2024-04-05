<?php

namespace App\Livewire;

use App\Notifications\SentSupplierRequest;
use Livewire\Component;

class ShowNotifications extends Component
{
    public $showModal = false;
    public $unreadNotifications;
    public $notifications;

    public function mount(): void
    {
        if (\Auth::check()) {
            $this->unreadNotifications = \Auth::user()->unreadNotifications()
                ->where('type', SentSupplierRequest::class)
                ->count();

            $this->notifications = \Auth::user()->notifications()
                ->where('type', SentSupplierRequest::class)
                ->latest()
                ->get();
        }
    }

    public function openModal(): void
    {
        $this->showModal = true;
        \Auth::user()->unreadNotifications()->update(['read_at' => now()]);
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
    }

    public function delete($id): void
    {
        if (\Auth::check()) {
            \Auth::user()->notifications()->where('id', $id)->delete();
            $this->notifications = \Auth::user()->notifications()
                ->where('type', SentSupplierRequest::class)
                ->latest()
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.show-notifications');
    }
}
