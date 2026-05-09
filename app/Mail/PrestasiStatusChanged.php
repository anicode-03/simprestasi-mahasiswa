<?php

namespace App\Mail;

use App\Models\Prestasi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrestasiStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $prestasi;
    public $statusText;

    /**
     * Create a new message instance.
     */
    public function __construct(Prestasi $prestasi)
    {
        $this->prestasi = $prestasi;
        $this->statusText = match($prestasi->status) {
            'disetujui' => 'Prestasi Anda telah DiSETUJUI oleh admin!',
            'ditolak' => 'Prestasi Anda DITOLAK oleh admin',
            'revisi' => 'Prestasi Anda perlu direvisi.',
            default => 'Status prestasi Anda berubah.',
        };
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Status Prestasi:' . $this->prestasi->nama_Kompetisi,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.prestasi_status_changed',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
