<?php

namespace App\Livewire;

use App\Notifications\SentSupplierRequest;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ShowNotifications extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $showModal = false;
    public $unreadNotifications = 0;

    public function mount(): void
    {
        if (\Auth::check()) {
            $this->unreadNotifications = \Auth::user()->notifications()->whereNull('read_at')->count();
        }
    }

    public function openModal(): void
    {
        $this->showModal = true;
        $this->unreadNotifications = 0;
        \Auth::user()->unreadNotifications()->update(['read_at' => now()]);
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function delete($id): void
    {
        if (\Auth::check()) {
            \Auth::user()->notifications()->where('id', $id)->delete();
            $this->dispatch('notify', content: __('Your notification was successfully deleted.'), type: 'success');
        }
    }

    public function render()
    {
        $notifications = [];
        if (\Auth::check()) {
            $notifications = \Auth::user()->notifications()->paginate(5);
        }

        return view('livewire.show-notifications', compact('notifications'));
    }
}
