<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiSurat extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     * $data akan berisi: ['nama' => ..., 'pesan' => ..., 'status' => ...]
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update Status Pengajuan Surat - STAI Sulthan Syarif Hasyim',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Kita akan menggunakan view 'emails.notifikasi'
        return new Content(
            view: 'emails.notifikasi',
        );
    }
}