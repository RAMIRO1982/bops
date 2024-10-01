<?php

namespace App\Livewire;

use App\Events\SupplierRequestSuggestedEvent;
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
        $this->dispatch('hide-loading');

        if (\Auth::check()) {
            \Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        }

        event(new SupplierRequestSuggestedEvent(auth()->user()->id));
    }

    public function delete($id): void
    {
        auth()->user()->notifications()->where('id', $id)->delete();
        $this->dispatch('notify', content: __('Your notification was successfully deleted.'), type: 'success');
    }

    public function render()
    {
        $notifications = auth()->user()->notifications()->paginate(5);

        return view('livewire.show-notifications', compact('notifications'));
    }
}
