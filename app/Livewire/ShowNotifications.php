<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ShowNotifications extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $showModal = false;

    #[On('show-notifications')]
    public function openModal(): void
    {
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function delete($id): void
    {
        \Auth::user()->notifications()->where('id', $id)->delete();
        $this->dispatch('notify', content: __('Your notification was successfully deleted.'), type: 'success');
    }

    public function render()
    {
        $notifications = \Auth::user()->notifications()->paginate(5);

        return view('livewire.show-notifications', compact('notifications'));
    }
}
