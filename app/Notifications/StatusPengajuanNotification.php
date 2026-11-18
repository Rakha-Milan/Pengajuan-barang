<?php

namespace App\Notifications;

use App\Models\Pengajuan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusPengajuanNotification extends Notification
{
    use Queueable;

    public Pengajuan $pengajuan;
    public string $statusLama;
    public string $statusBaru;
    public ?string $pesan;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        Pengajuan $pengajuan,
        string $statusLama,
        string $statusBaru,
        ?string $pesan = null
    ) {
        $this->pengajuan = $pengajuan;
        $this->statusLama = $statusLama;
        $this->statusBaru = $statusBaru;
        $this->pesan = $pesan;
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
     * Format label status yang rapi
     */
    private function labelStatus(string $status): string
    {
        $s = strtolower(trim($status));
        if (in_array($s, ['proses', 'sedang diproses', 'in progress'])) {
            return 'Sedang Diproses';
        } elseif (in_array($s, ['selesai', 'disetujui', 'approved'])) {
            return 'Disetujui / Selesai';
        } elseif (in_array($s, ['ditolak', 'rejected'])) {
            return 'Ditolak';
        }
        return 'Menunggu Diproses';
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $label = $this->labelStatus($this->statusBaru);

        return [
            'pengajuan_id' => $this->pengajuan->id,
            'nama_barang' => $this->pengajuan->nama_barang,
            'jumlah' => $this->pengajuan->jumlah,
            'status_lama' => $this->statusLama,
            'status_baru' => $this->statusBaru,
            'judul' => 'Status Pengajuan Diperbarui',
            'pesan' => "Pengajuan \"{$this->pengajuan->nama_barang}\" telah diperbarui statusnya menjadi: {$label}.",
            'pesan_admin' => $this->pesan,
            'tipe' => 'status_diubah',
        ];
    }
}

