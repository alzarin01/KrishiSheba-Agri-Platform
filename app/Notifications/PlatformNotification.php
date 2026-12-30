<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * One bilingual notification used for every in-app + email alert.
 */
class PlatformNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $titleBn,
        public string $titleEn,
        public string $bodyBn,
        public string $bodyEn,
        public string $path,
        public string $icon = 'fa-bell',
        public bool $email = false,
    ) {}

    public function via(object $notifiable): array
    {
        return $this->email ? ['database', 'mail'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("{$this->titleBn} | {$this->titleEn}")
            ->greeting($notifiable->name)
            ->line($this->bodyBn)
            ->line($this->bodyEn)
            ->action('KrishiSheba', url($this->path));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title_bn' => $this->titleBn,
            'title_en' => $this->titleEn,
            'body_bn' => $this->bodyBn,
            'body_en' => $this->bodyEn,
            'path' => $this->path,
            'icon' => $this->icon,
        ];
    }
}
