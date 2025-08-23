<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PengajuanBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $jenis;
    protected $kode;
    protected $pengaju;

    public function __construct($jenis, $kode, $pengaju)
    {
        $this->jenis = $jenis;
        $this->kode = $kode;
        $this->pengaju = $pengaju;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'pengajuan_baru',
            'message' => 'Pengajuan baru ' . $this->jenis . ' dari ' . $this->pengaju,
            'details' => 'Kode: ' . $this->kode,
            'action_url' => $this->getActionUrl(),
            'icon' => 'fa-file-alt',
            'color' => 'info'
        ];
    }

    protected function getActionUrl()
    {
        if ($this->jenis === 'Peminjaman Prasarana') {
            return route('baak.peminjaman.prasarana.show', $this->kode);
        } elseif ($this->jenis === 'Peminjaman Sarana') {
            return route('baak.peminjaman.sarana.show', $this->kode);
        } elseif ($this->jenis === 'Pengaduan') {
            return route('baak.pengaduan.show', $this->kode);
        }

        return '#'; // fallback kalau ga ketemu
    }

}
