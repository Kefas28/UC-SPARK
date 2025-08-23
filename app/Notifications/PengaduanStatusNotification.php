<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PengaduanStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $judul;
    public $status;
    public $solusi;

    /**
     * Create a new notification instance.
     */
    public function __construct($judul, $status, $solusi = null)
    {
        $this->judul = $judul;
        $this->status = $status;
        $this->solusi = $solusi;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mailMessage = (new MailMessage)
                    ->subject('Status Pengaduan Anda Telah Diperbarui')
                    ->greeting('Halo ' . $notifiable->name . ',')
                    ->line('Status pengaduan Anda telah diperbarui:')
                    ->line('Judul: ' . $this->judul)
                    ->line('Status: ' . ucfirst($this->status));

        if ($this->solusi) {
            $mailMessage->line('Solusi: ' . $this->solusi);
        }

        $mailMessage->action('Lihat Pengaduan', url('/pengaduan'))
                    ->line('Terima kasih telah menggunakan layanan kami.');

        return $mailMessage;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $message = 'Status pengaduan "' . $this->judul . '" diubah menjadi ' . $this->status;

        if ($this->solusi) {
            $message .= ' dengan solusi: ' . $this->solusi;
        }

        return [
            'judul' => $this->judul,
            'status' => $this->status,
            'solusi' => $this->solusi,
            'message' => $message,
            'url' => '/pengaduan',
        ];
    }
}
