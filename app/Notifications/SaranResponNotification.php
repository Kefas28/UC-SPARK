<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SaranResponNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $judul;
    protected $respon;

    public function __construct($judul, $respon)
    {
        $this->judul = $judul;
        $this->respon = $respon;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Respon untuk Saran/Masukan Anda')
            ->line('Anda menerima respon untuk saran/masukan: ' . $this->judul)
            ->line('Respon: ' . $this->respon)
            ->action('Lihat Detail', route($notifiable->role . '.saran.index'))
            ->line('Terima kasih telah memberikan masukan!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Respon untuk saran/masukan Anda: ' . $this->judul,
            'action_url' => route($notifiable->role . '.saran.index'),
            'type' => 'saran_respon',
            'icon' => 'comment-dots',
            'color' => 'info',
        ];
    }
}
