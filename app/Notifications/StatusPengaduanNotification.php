<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class StatusPengaduanNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $judul;
    protected $status;
    protected $solusi;

    public function __construct($judul, $status, $solusi)
    {
        $this->judul = $judul;
        $this->status = $status;
        $this->solusi = $solusi;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'status_pengaduan',
            'message' => 'Status pengaduan Anda diperbarui: ' . $this->judul,
            'details' => 'Status: ' . ucfirst($this->status) . ($this->solusi ? ' | Solusi: ' . $this->solusi : ''),
            'action_url' => route($notifiable->role . '.pengaduan.index'),
            'icon' => 'fa-exclamation-circle',
            'color' => $this->status === 'selesai' ? 'success' : 'info'
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Status Pengaduan: ' . $this->judul)
            ->line('Status pengaduan Anda telah diperbarui:')
            ->line('Judul: ' . $this->judul)
            ->line('Status: ' . ucfirst($this->status))
            ->line($this->solusi ? 'Solusi: ' . $this->solusi : '')
            ->action('Lihat Pengaduan', route($notifiable->role . '.pengaduan.index'));
    }
}
