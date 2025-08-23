<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PeminjamanStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $status;
    protected $reason;
    protected $kode;

    public function __construct($status, $reason, $kode)
    {
        $this->status = $status;
        $this->reason = $reason;
        $this->kode = $kode;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'peminjaman_status',
            'message' => $this->status === 'disetujui'
                ? 'Peminjaman prasarana #'.$this->kode.' telah disetujui'
                : 'Peminjaman prasarana #'.$this->kode.' ditolak',
            'details' => $this->status === 'ditolak' ? $this->reason : null,
            'action_url' => route($notifiable->role . '.peminjaman.prasarana.index'),
            'status' => $this->status,
            'icon' => $this->status === 'disetujui' ? 'fa-check-circle' : 'fa-times-circle',
            'color' => $this->status === 'disetujui' ? 'success' : 'danger'
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Status Peminjaman Prasarana #' . $this->kode)
            ->line('Status peminjaman Anda telah diperbarui:')
            ->line('Kode Peminjaman: ' . $this->kode)
            ->line('Status: ' . ($this->status === 'disetujui' ? 'Disetujui' : 'Ditolak'))
            ->line($this->status === 'ditolak' ? 'Alasan: ' . $this->reason : '')
            ->action('Lihat Detail', route($notifiable->role . '.peminjaman.prasarana.index'));
    }
}
