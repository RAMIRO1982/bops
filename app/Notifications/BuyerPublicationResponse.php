<?php

namespace App\Notifications;

use App\Models\BuyerPublication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BuyerPublicationResponse extends Notification implements ShouldQueue
{
    use Queueable;

    public BuyerPublication $buyerPublication;

    public function __construct(BuyerPublication $buyerPublication)
    {
        $this->buyerPublication = $buyerPublication;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'buyer_publication_id' => $this->buyerPublication->buyer_publication_id,
            'user' => $this->buyerPublication->user->full_name,
            'company' => $this->buyerPublication->user->company->name,
        ];
    }
}
