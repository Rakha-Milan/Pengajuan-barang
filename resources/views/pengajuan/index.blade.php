@extends('layouts.app')

@section('title', 'Data Pengajuan - Sistem Pengajuan Barang')
@section('header-title', 'Data Pengajuan')
@section('header-subtitle', 'Kelola dan pantau seluruh pengajuan barang.')

@section('content')

    <div class="section-card">
        <div class="section-header">
            <div class="section-header-title">
                <h2>Daftar Pengajuan Barang</h2>
                <span class="badge-count">{{ $pengajuans->count() }} data</span>
            </div>
            
            <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Tambah Pengajuan</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No.</th>
                        <th>Nama Barang</th>
                        <th style="text-align: right;">Harga Satuan</th>
                        <th style="text-align: center;">Jumlah</th>
                        <th style="text-align: right;">Total Nilai</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th style="width: 140px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $pengajuan)
                        @php
                            $rawStatus = strtolower(trim($pengajuan->status));
                            $badgeClass = 'menunggu';
                            $displayStatus = 'Menunggu Diproses';

                            if (in_array($rawStatus, ['sedang diproses', 'proses', 'in progress'])) {
                                $badgeClass = 'proses';
                                $displayStatus = 'Sedang Diproses';
                            } elseif (in_array($rawStatus, ['selesai', 'disetujui', 'approved'])) {
                                $badgeClass = 'selesai';
                                $displayStatus = 'Selesai';
                            } elseif (in_array($rawStatus, ['ditolak', 'rejected'])) {
                                $badgeClass = 'ditolak';
                                $displayStatus = 'Ditolak';
                            } else {
                                $badgeClass = 'menunggu';
                                $displayStatus = 'Menunggu Diproses';
                            }

                            $tanggal = '-';
                            if (!empty($pengajuan->tanggal_pengajuan)) {
                                $tanggal = \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y');
                            } elseif (!empty($pengajuan->created_at)) {
                                $tanggal = $pengajuan->created_at->translatedFormat('d F Y');
                            }

                            $hargaSatuan = (float) ($pengajuan->harga_satuan ?? 0);
                            $totalNilai = $hargaSatuan * (int) ($pengajuan->jumlah ?? 0);
                        @endphp
                        <tr>
                            <td style="text-align: center; color: #64748b; font-weight: 500;">
                                {{ $loop->iteration }}
                            </td>
                            <td>
                                <div class="item-name-cell">{{ $pengajuan->nama_barang }}</div>
                                @if(!empty($pengajuan->nama_staff))
                                    <div class="item-staff-subtitle">Diajukan oleh: {{ $pengajuan->nama_staff }}</div>
                                @endif
                                @if(!empty($pengajuan->alasan) && $pengajuan->alasan !== '-')
                                    <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">
                                        Keterangan: {{ $pengajuan->alasan }}
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: right; font-weight: 500; color: #334155;">
                                Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                <span class="qty-badge">{{ number_format($pengajuan->jumlah) }} unit</span>
                            </td>
                            <td style="text-align: right; font-weight: 600; color: #0f172a;">
                                Rp{{ number_format($totalNilai, 0, ',', '.') }}
                            </td>
                            <td>
                                <span style="color: #475569;">{{ $tanggal }}</span>
                            </td>
                            <td>
                                <span class="status-badge {{ $badgeClass }}">
                                    <span class="status-dot"></span>
                                    {{ $displayStatus }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                    <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn-action-view" title="Lihat detail pengajuan">
                                        <span>Detail</span>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('pengajuan.edit', $pengajuan->id) }}" class="btn-action-view" title="Ubah data pengajuan">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengajuan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-delete" title="Hapus pengajuan">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    </div>
                                    <h3>Belum ada data pengajuan</h3>
                                    <p>Mulai tambahkan pengajuan barang pertama Anda untuk dicatat dalam sistem.</p>
                                    <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>+ Tambah Pengajuan Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
