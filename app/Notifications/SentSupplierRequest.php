<?php

namespace App\Notifications;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class SentSupplierRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public SupplierRequest $supplierRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(SupplierRequest $supplierRequest, $locale = 'en')
    {
        $this->locale = $locale;
        $this->supplierRequest = $supplierRequest->load('user');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('🌟 New Supplier Requests in Your Categories!'))
            ->greeting(__('Hello').' '.$notifiable->name.',')
            ->line(__('Great news! 🎉 Other buyers in your areas of interest have published new supplier requests.'))
            ->line(__('This is a fantastic opportunity for you to explore and connect with potential suppliers that match your needs.'))
            ->line(__('We encourage you to check out these requests related to your company’s categories.'))
            ->action(__('View Supplier Requests'), route('buyer-suggestion', $this->supplierRequest))
            ->line(new HtmlString('<p>'.__('If you\'d prefer not to receive notifications like this, you can manage your preferences by clicking').' <a href="'.route('stop-notification', ['sent-supplier-request', md5($notifiable->id.'bops')]).'" target="_blank" style="color:#336699; text-decoration:underline;">'.__('here').'</a>.</p>'));

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'supplier_request_id' => $this->supplierRequest->id,
            'user' => $this->supplierRequest->user->full_name,
            'company' => $this->supplierRequest->user->company->name,
        ];
    }
}
