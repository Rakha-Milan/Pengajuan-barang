@extends('layouts.app')

@section('title', 'Detail Pengajuan - Sistem Pengajuan Barang')
@section('header-title', 'Detail Pengajuan')
@section('header-subtitle', 'Informasi lengkap pengajuan barang.')

@section('content')
    <div class="form-card">
        <h2 class="form-card-title">{{ $pengajuan->nama_barang }}</h2>
        <div class="detail-grid">
            <div><strong>Pengaju</strong><span>{{ $pengajuan->nama_staff ?: $pengajuan->user?->name }}</span></div>
            <div><strong>Jumlah</strong><span>{{ number_format($pengajuan->jumlah) }} unit</span></div>
            <div><strong>Harga Satuan</strong><span>Rp{{ number_format($pengajuan->harga_satuan ?? 0, 0, ',', '.') }}</span></div>
            <div><strong>Total Harga</strong><span>Rp{{ number_format($pengajuan->total_harga, 0, ',', '.') }}</span></div>
            <div><strong>Tanggal</strong><span>{{ $pengajuan->tanggal_pengajuan?->translatedFormat('d F Y') ?: '-' }}</span></div>
            <div><strong>Status</strong><span>{{ ucfirst($pengajuan->status) }}</span></div>
        </div>
        <div class="form-group"><strong>Keterangan</strong><p>{{ $pengajuan->alasan ?: '-' }}</p></div>
        <a href="{{ route('pengajuan.index') }}" class="btn-secondary">Kembali</a>
    </div>
@endsection
