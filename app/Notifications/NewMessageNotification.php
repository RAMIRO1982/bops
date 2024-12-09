<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public User $chatter;

    public function __construct(User $chatter, $locale = 'en')
    {
        $this->chatter = $chatter;
        $this->locale = $locale;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $chatterSignature = $this->chatter->company->name;

        if (isset($this->chatter->department)) {
            $chatterSignature .= ' | '.$this->chatter->department->name;
        }

        if (isset($this->chatter->position)) {
            $chatterSignature .= ' | '.$this->chatter->position->name;
        }

        return (new MailMessage)
            ->subject($this->chatter->name.' '.__('from').' '.$this->chatter->company->name.' '.__('just messaged you'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('1 new message awaits your response'))
            ->with(new HtmlString('<div><b>'.$this->chatter->full_name.'</b></div><div>'.$chatterSignature.'</div>'))
            ->action(__('View message'), url(route('chat.index')))
            ->line(new HtmlString('<p>'.__('If you\'d prefer not to receive notifications like this, you can manage your preferences by clicking').' <a href="'.route('stop-notification', ['unread-messages', md5($notifiable->id.'bops')]).'" target="_blank" style="color:#336699; text-decoration:underline;">'.__('here').'</a>.</p>'));
    }
}
