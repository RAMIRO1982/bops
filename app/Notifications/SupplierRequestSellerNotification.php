<?php

namespace App\Notifications;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupplierRequestSellerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public SupplierRequest $supplierRequest;

    public function __construct(SupplierRequest $supplierRequest, $locale = 'en')
    {
        $this->supplierRequest = $supplierRequest->load('user');
        $this->locale = $locale;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('🚀 Increase Your Sales! A New Supplier Search is Available'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('You have a new opportunity to increase your sales. 💰'))
            ->line(__('We recommend you apply to this supplier search related to your company’s categories.'))
            ->action(__('View Supplier Search'), route('seller-suggestion', $this->supplierRequest));
    }

    public function toArray($notifiable): array
    {
        return [
            'supplier_request_id' => $this->supplierRequest->id,
            'user' => $this->supplierRequest->user->full_name,
            'company' => $this->supplierRequest->user->company->name,
        ];
    }
}
