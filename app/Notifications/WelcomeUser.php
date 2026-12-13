<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeUser extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada sistem Vand Audio Light Rent.')
            ->line('Berikut informasi akun Anda:')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Role: ' . ucfirst($notifiable->role))
            ->action('Login Sekarang', route('login'))
            ->salutation('Salam, Tim Vand Audio Light Rent');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
