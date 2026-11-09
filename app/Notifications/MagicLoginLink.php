<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MagicLoginLink extends Notification
{
    public function __construct(public string $url) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Ton lien de connexion Prompteo')
            ->greeting('Bonjour,')
            ->line('Clique sur le bouton pour te connecter à Prompteo. Le lien reste valable 30 minutes.')
            ->action('Me connecter', $this->url)
            ->line('Si tu n\'as rien demandé, ignore simplement cet email.');
    }
}
