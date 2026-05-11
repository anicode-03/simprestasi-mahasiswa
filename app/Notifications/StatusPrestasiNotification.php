<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusPrestasiNotification extends Notification
{
    use Queueable;

    protected $prestasi;
    protected $status;
    protected $pesanTambahan;


    /**
     * Create a new notification instance.
     */
    public function __construct($prestasi, $status, $pesanTambahan = null)
    {
        $this->prestasi = $prestasi;
        $this->status = $status;
        $this->pesanTambahan = $pesanTambahan;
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


    public function toDatabase($notifiable) {

        return [
            'title' => 'Update Status Prestasi',
            'prestasi_id' => $this->prestasi->id,
            'nama_kompetisi' => $this->prestasi->nama_kompetisi,
            'status' => $this->status,
            'catatan_admin' => $this->prestasi->catatan_admin,
            'message' => $this->getMessage(),
        ];
    }

    public function getMessage() {
        return match ($this->status) {
            'disetujui' => 'Prestasi "' . $this->prestasi->nama_kompetisi . '" telah DISETUJUI oleh admin.',
            'ditolak'   => 'Prestasi "' . $this->prestasi->nama_kompetisi . '" DITOLAK. Catatan: ' . ($this->prestasi->catatan_admin ?? '-'),
            'revisi'    => 'Prestasi "' . $this->prestasi->nama_kompetisi . '" perlu direvisi. Catatan: ' . ($this->prestasi->catatan_admin ?? '-'),
            default     => 'Status prestasi Anda berubah.',
        };
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
