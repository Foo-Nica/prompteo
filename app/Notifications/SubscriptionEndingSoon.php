<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class SubscriptionEndingSoon extends Notification
{
    public function __construct(public int $daysLeft, public Carbon $endsAt) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Ton abonnement Prompteo se termine dans '.$this->daysLeft.' jours')
            ->greeting('Bonjour,')
            ->line('Ton abonnement Prompteo se termine le '.$this->endsAt->translatedFormat('j F Y').'.')
            ->line('Renouvelle-le pour garder tes prompts personnalisés, les IA conseillées et les conseils pas à pas.')
            ->action('Renouveler mon abonnement', route('subscription.show'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return ['days_left' => $this->daysLeft, 'ends_at' => $this->endsAt->toIso8601String()];
    }
}
