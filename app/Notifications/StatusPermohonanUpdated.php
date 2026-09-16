<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusPermohonanUpdated extends Notification
{
    use Queueable;

    protected $permohonan;
    protected $tipe;   // admin / user
    protected $status; // pending / proses / selesai / ditolak

    public function __construct($permohonan, $tipe = 'user', $status = null)
    {
        $this->permohonan = $permohonan;
        $this->tipe = $tipe;
        $this->status = $status ?? $permohonan->status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        // =========================
        // NOTIFIKASI UNTUK ADMIN
        // =========================
        if ($this->tipe === 'admin') {

            if ($this->status === 'pending') {
                return [
                    'tipe' => 'admin',
                    'judul' => 'Permohonan Baru',
                    'pesan' => $this->permohonan->user->name . ' mengirim permohonan baru.',
                    'permohonan_id' => $this->permohonan->id_permohonan
                ];
            }

            if ($this->status === 'pending') {

                return [
                    'tipe' => 'user',
                    'judul' => 'Billing Telah Diterbitkan',
                    'pesan' => 'Billing permohonan Anda telah diterbitkan. Silakan download billing dan lakukan pembayaran.',
                    'permohonan_id' => $this->permohonan->id_permohonan
                ];
            }

            if ($this->status === 'proses') {
                return [
                    'tipe' => 'admin',
                    'judul' => 'Upload Bukti Pembayaran',
                    'pesan' => $this->permohonan->user->name . ' telah mengupload bukti pembayaran.',
                    'permohonan_id' => $this->permohonan->id_permohonan
                ];
            }
        }

        // =========================
        // NOTIFIKASI UNTUK USER
        // =========================
        return [
            'tipe' => 'user',
            'judul' => 'Status Permohonan Diperbarui',
            'pesan' => 'Status permohonan Anda berubah menjadi: ' . ucfirst($this->status),
            'permohonan_id' => $this->permohonan->id_permohonan
        ];
    }
}
