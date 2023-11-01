<?php

namespace App\Livewire;

use App\Models\SupplierRequest;
use App\Notifications\SentSupplierRequest;
use Livewire\Component;

class ShowSentNotificationList extends Component
{
    public $sentNotifications;

    public function mount(): void
    {
        $this->updateSentNotifications();
    }

    public function updateSentNotifications(): void
    {
        $this->sentNotifications = \Auth::user()->notifications()->where('type',
            SentSupplierRequest::class)->get();
    }

    public function deleteSupplierRequest($notificationId): void
    {
        $notification = \Auth::user()->notifications()->where('id', $notificationId)->first();
        $supplierRequest = SupplierRequest::find($notification->data['supplier_request_id']);
        $supplierRequest->delete();
        $notification->delete();

        $this->updateSentNotifications();
    }

    public function render()
    {
        return view('livewire.show-sent-notification-list');
    }
}
