<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token, public bool $akunBaru = false)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);
        $menit = config('auth.passwords.users.expire', 60);

        // HANYA UNTUK UJI LOKAL: tautan dicatat di log supaya mudah disalin saat MAIL_MAILER=log
        Log::info('LINK RESET PASSWORD: ' . $url);

        $mail = (new MailMessage)
            ->subject($this->akunBaru ? 'Akun Anda Berhasil Dibuat: Atur Password' : 'Reset Password Akun Anda')
            ->greeting('Halo, ' . $notifiable->name . '!');

        if ($this->akunBaru) {
            $mail->line('Akun Anda di Vand Audio Light Rent berhasil dibuat.')
                 ->line('Jika Anda ingin mengatur ulang password, gunakan tombol di bawah ini.');
        } else {
            $mail->line('Kami menerima permintaan reset password untuk akun Anda.');
        }

        return $mail
            ->action('Atur Password', $url)
            ->line('Link ini berlaku selama ' . $menit . ' menit.')
            ->line('Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.')
            ->salutation('Salam, Tim Vand Audio Light Rent');
    }
}
