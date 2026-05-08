<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SystemNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly ?string $url = null,
        private readonly string $level = 'info',
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage())
            ->subject($this->title)
            ->greeting('Halo,')
            ->line($this->message);

        if (!empty($this->url)) {
            $mail->action('Buka Detail', $this->url);
        }

        return $mail->line($this->buildClosingLine())
            ->salutation('Salam, Eventix');
    }

    private function buildClosingLine(): string
    {
        return match ($this->level) {
            'success' => 'Status terbaru ini juga penting untuk tindak lanjut booking atau akun Anda.',
            'warning' => 'Mohon cek informasi ini sesegera mungkin agar tidak mengganggu rencana Anda.',
            'danger' => 'Silakan segera tinjau detailnya agar masalah bisa ditangani lebih cepat.',
            default => 'Email ini dikirim otomatis oleh sistem Eventix untuk memastikan Anda tidak melewatkan update penting.',
        };
    }
}
