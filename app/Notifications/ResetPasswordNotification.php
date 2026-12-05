<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Email tautan atur ulang kata sandi (bahasa Indonesia, dikirim lewat antrean). */
class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $token) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire');
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);

        return (new MailMessage)
            ->subject('Atur ulang kata sandi akun VenYou')
            ->greeting('Halo, '.($notifiable->name ?? 'Pengguna').'!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun VenYou kamu.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini berlaku selama {$minutes} menit dan hanya bisa dipakai sekali.")
            ->line('Jika kamu tidak meminta ini, abaikan saja email ini. Kata sandi kamu tidak akan berubah.')
            ->salutation('Salam, Tim VenYou');
    }
}
