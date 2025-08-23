<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DosenTidakHadirNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $dosen;
    protected $mataKuliah;
    protected $tanggal;
    protected $alasan;

    /**
     * Create a new notification instance.
     */
    public function __construct($dosen, $mataKuliah, $tanggal, $alasan)
    {
        $this->dosen = $dosen;
        $this->mataKuliah = $mataKuliah;
        $this->tanggal = $tanggal;
        $this->alasan = $alasan;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        // Mengirim via database dan email
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Konfirmasi Ketidakhadiran Dosen')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Dosen ' . $this->dosen . ' tidak dapat menghadiri perkuliahan dengan detail berikut:')
            ->line('Mata Kuliah: ' . $this->mataKuliah)
            ->line('Tanggal: ' . $this->tanggal)
            ->line('Alasan: ' . $this->alasan)
            ->action('Lihat Jadwal', url('/baak/jadwal'))
            ->line('Silakan atur ulang jadwal atau cari pengganti jika diperlukan.');
    }

    /**
     * Get the array representation for database notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Dosen ' . $this->dosen . ' tidak hadir untuk ' . $this->mataKuliah . ' pada ' . $this->tanggal,
            'action_url' => url('/baak/jadwal'),
            'type' => 'dosen_tidak_hadir',
            'details' => [
                'dosen' => $this->dosen,
                'mata_kuliah' => $this->mataKuliah,
                'tanggal' => $this->tanggal,
                'alasan' => $this->alasan
            ]
        ];
    }
}
