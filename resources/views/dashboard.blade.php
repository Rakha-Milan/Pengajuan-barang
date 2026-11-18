@extends('layouts.app')

@section('title', 'Dashboard - Sistem Pengajuan Barang')
@section('header-title', auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Dashboard Pengguna')
@section('header-subtitle', auth()->user()->isAdmin() ? 'Ringkasan seluruh data pengajuan barang.' : 'Ringkasan pengajuan barang Anda.')

@section('content')

    <style>
        .dashboard-action-buttons {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-status-approve,
        .btn-status-reject {
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 9px;
        }

        .btn-status-approve {
            background: #ecfdf5;
            color: #047857;
        }

        .btn-status-reject {
            background: #fef2f2;
            color: #dc2626;
        }

        .approval-dialog {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .25);
            max-width: 460px;
            padding: 24px;
            width: calc(100% - 32px);
        }

        .approval-dialog::backdrop {
            background: rgba(15, 23, 42, .5);
        }

        .approval-dialog h2 {
            color: #0f172a;
            font-size: 18px;
            margin: 0 0 8px;
        }

        .approval-dialog p {
            color: #64748b;
            font-size: 13px;
            margin: 0 0 16px;
        }

        .approval-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }
    </style>

    @if ($errors->any())
        <div class="alert-danger">
            <div>
                <strong>Pesan persetujuan belum valid:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- 1. EMPAT KARTU STATISTIK UTAMA (BERDASARKAN STATUS) -->
    <div class="stats-grid-4">
        
        <!-- Kartu 1: Total Pengajuan -->
        <div class="stat-card stat-blue">
            <div class="stat-content">
                <span class="stat-label">Total Pengajuan</span>
                <span class="stat-number">{{ number_format($totalPengajuan) }}</span>
            </div>
        </div>

        <!-- Kartu 2: Menunggu Diproses -->
        <div class="stat-card stat-amber">
            <div class="stat-content">
                <span class="stat-label">Menunggu Diproses</span>
                <span class="stat-number">{{ number_format($menungguDiproses) }}</span>

            </div>
        </div>

        <!-- Kartu 3: Sedang Diproses -->
        <div class="stat-card stat-cyan">
            <div class="stat-content">
                <span class="stat-label">Sedang Diproses</span>
                <span class="stat-number">{{ number_format($sedangDiproses) }}</span>
            </div>
        </div>

        <!-- Kartu 4: Selesai -->
        <div class="stat-card stat-emerald">
            <div class="stat-content">
                <span class="stat-label">Selesai</span>
                <span class="stat-number">{{ number_format($selesai) }}</span>
            </div>
        </div>

    </div>

    <!-- 2. BAGIAN AKTIVITAS PENGAJUAN TERBARU (MAKSIMAL 5 DATA) -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-header-title">
                <h2>Aktivitas Pengajuan Terbaru</h2>
                <span class="badge-count">{{ $pengajuanTerbaru->count() }} data</span>
            </div>
            <a href="{{ route('pengajuan.index') }}" class="btn-link">
                <span>Lihat Semua Data Pengajuan</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No.</th>
                        <th>Nama Barang</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-center" style="width: 100px;">Jumlah</th>
                        <th class="text-right">Total Nilai</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th style="width: 180px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTerbaru as $pengajuan)
                        @php
                            $rawStatus = strtolower(trim($pengajuan->status));
                            $isPending = in_array($rawStatus, ['menunggu', 'menunggu diproses', 'pending'], true);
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
                            <td class="text-center" style="color: #64748b; font-weight: 500;">
                                {{ $loop->iteration }}
                            </td>
                            <td>
                                <div class="item-name-cell">{{ $pengajuan->nama_barang }}</div>
                                @if(!empty($pengajuan->nama_staff))
                                    <div class="item-staff-subtitle">Diajukan oleh: {{ $pengajuan->nama_staff }}</div>
                                @endif
                            </td>
                            <td class="text-right" style="font-weight: 500; color: #334155;">
                                Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="qty-badge">{{ number_format($pengajuan->jumlah) }} unit</span>
                            </td>
                            <td class="text-right" style="font-weight: 600; color: #0f172a;">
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
                                @if(auth()->user()->isAdmin() && $isPending)
                                    <div class="dashboard-action-buttons">
                                        <button
                                            type="button"
                                            class="btn-status-approve"
                                            onclick="document.getElementById('approval-dialog-{{ $pengajuan->id }}').showModal()"
                                        >Setuju</button>
                                        <form
                                            action="{{ route('pengajuan.status', $pengajuan->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak pengajuan ini?');"
                                            style="display: inline;"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit" class="btn-status-reject">Tolak</button>
                                        </form>
                                    </div>
                                    <dialog class="approval-dialog" id="approval-dialog-{{ $pengajuan->id }}">
                                        <form action="{{ route('pengajuan.status', $pengajuan->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Disetujui">
                                            <h2>Setujui pengajuan?</h2>
                                            <p>{{ $pengajuan->nama_barang }} — {{ number_format($pengajuan->jumlah) }} unit</p>
                                            <label for="pesan-{{ $pengajuan->id }}" class="form-label">Pesan untuk pemohon</label>
                                            <textarea
                                                id="pesan-{{ $pengajuan->id }}"
                                                name="pesan"
                                                class="form-textarea"
                                                rows="4"
                                                maxlength="1000"
                                                required
                                            >Pengajuan disetujui. Silakan ke ruangan saya untuk mengambil barang.</textarea>
                                            <div class="approval-dialog-actions">
                                                <button type="button" class="btn-secondary" onclick="this.closest('dialog').close()">Batal</button>
                                                <button type="submit" class="btn-primary">Setujui &amp; Kirim Pesan</button>
                                            </div>
                                        </form>
                                    </dialog>
                                @else
                                    <a href="{{ route('pengajuan.index') }}" class="btn-action-view" title="Lihat di Data Pengajuan">
                                        <span>Rincian</span>
                                    </a>
                                @endif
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
                                    <h3>Belum ada pengajuan</h3>
                                    <p>Data pengajuan barang yang baru akan ditampilkan secara otomatis di sini.</p>
                                    <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Tambah Pengajuan Baru</span>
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
