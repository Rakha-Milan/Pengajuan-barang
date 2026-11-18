<?php

namespace App\Notifications;

use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengajuanBaruNotification extends Notification
{
    use Queueable;

    public Pengajuan $pengajuan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pengajuan $pengajuan)
    {
        $this->pengajuan = $pengajuan;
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
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $namaStaff = $this->pengajuan->nama_staff ?: ($this->pengajuan->user?->name ?? 'Staff');
        $waktuPengajuan = $this->pengajuan->created_at 
            ? Carbon::parse($this->pengajuan->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') 
            : Carbon::now('Asia/Jakarta')->format('d M Y, H:i');

        return [
            'pengajuan_id' => $this->pengajuan->id,
            'nama_staff' => $namaStaff,
            'nama_barang' => $this->pengajuan->nama_barang,
            'jumlah' => $this->pengajuan->jumlah,
            'harga_satuan' => (float) ($this->pengajuan->harga_satuan ?? 0),
            'total_harga' => (float) ($this->pengajuan->total_harga ?? 0),
            'tanggal_pengajuan' => $this->pengajuan->tanggal_pengajuan,
            'waktu_pengajuan' => $waktuPengajuan,
            'judul' => 'Pengajuan Baru Masuk',
            'pesan' => "{$namaStaff} mengajukan {$this->pengajuan->nama_barang} sebanyak {$this->pengajuan->jumlah} unit.",
            'tipe' => 'pengajuan_baru',
        ];
    }
}
