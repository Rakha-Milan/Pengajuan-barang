<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_staff',
        'nama_barang',
        'jumlah',
        'harga_satuan',
        'alasan',
        'tanggal_pengajuan',
        'status',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'jumlah' => 'integer',
        'harga_satuan' => 'float',
    ];

    /**
     * Relasi ke pembuat pengajuan (User)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status)) IN (?, ?, ?)', [
            'disetujui',
            'approved',
            'selesai',
        ]);
    }

    /**
     * Hitung total harga = harga_satuan * jumlah
     */
    public function getTotalHargaAttribute()
    {
        return (float) ($this->harga_satuan ?? 0) * (int) ($this->jumlah ?? 0);
    }
}
