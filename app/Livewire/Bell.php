<?php

namespace App\Livewire;

use Livewire\Component;

class Bell extends Component
{
    public $unreadNotifications = 0;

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
            $this->unreadNotifications = \Auth::user()->notifications()->whereNull('read_at')->count();
        }

        return view('livewire.bell');
    }
}
