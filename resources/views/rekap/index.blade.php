@extends('layouts.app')

@section('title', 'Rekap Pengajuan - Sistem Pengajuan Barang')
@section('header-title', 'Rekap Pengajuan')
@section('header-subtitle', 'Ringkasan nilai pengajuan dan rincian barang berdasarkan periode.')

@section('content')

    <!-- NAVIGASI TAB UTAMA: REKAP BULANAN VS PERIODE CEPAT -->
    <div class="main-tab-nav" role="tablist">
        <button type="button" class="main-tab-btn {{ $activeTab === 'bulanan' ? 'active' : '' }}" id="main-tab-btn-bulanan" onclick="switchMainTab('bulanan')">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>Rekap Bulanan (Januari - Desember)</span>
        </button>

        <button type="button" class="main-tab-btn {{ $activeTab === 'periode' ? 'active' : '' }}" id="main-tab-btn-periode" onclick="switchMainTab('periode')">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Rekap Periode Berjalan (Minggu / Bulan / Tahun Ini)</span>
        </button>
    </div>


    <!-- ========================================================================= -->
    <!-- TAB 1: REKAP BULANAN JANUARI - DESEMBER PER TAHUN                         -->
    <!-- ========================================================================= -->
    <div class="main-tab-pane {{ $activeTab === 'bulanan' ? 'active' : '' }}" id="main-pane-bulanan">

        <!-- FILTER TAHUN & BULAN -->
        <div class="filter-card">
            <form action="{{ route('rekap.index') }}" method="GET" style="display: flex; align-items: center; justify-content: space-between; width: 100%; flex-wrap: wrap; gap: 14px;">
                <input type="hidden" name="tab" value="bulanan">

                <div class="filter-form-group">
                    <!-- Dropdown Pilihan Tahun -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <label for="filter-tahun" style="font-size: 13.5px; font-weight: 600; color: #334155;">
                            Tahun:
                        </label>
                        <select name="tahun" id="filter-tahun" class="filter-select" onchange="this.form.submit()">
                            @foreach ($yearsInDb as $yr)
                                <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>
                                    Tahun {{ $yr }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dropdown Pilihan Bulan -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <label for="filter-bulan" style="font-size: 13.5px; font-weight: 600; color: #334155;">
                            Bulan:
                        </label>
                        <select name="bulan" id="filter-bulan" class="filter-select" onchange="onMonthSelectChange(this.value)">
                            @foreach ($indonesianMonths as $mNum => $mName)
                                <option value="{{ $mNum }}" {{ $selectedMonth == $mNum ? 'selected' : '' }}>
                                    {{ $mName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Filter Data</span>
                    </button>
                </div>

                <div style="font-size: 13px; color: #64748b; font-weight: 500;">
                    Menampilkan laporan 12 bulan untuk <strong>Tahun {{ $selectedYear }}</strong>
                </div>
            </form>
        </div>

        <!-- 12 KARTU REKAP BULANAN (JANUARI - DESEMBER) -->
        <div class="monthly-grid">
            @foreach ($rekapBulanan as $mNum => $bData)
                <div 
                    class="month-card {{ $selectedMonth == $mNum ? 'active' : '' }}" 
                    id="month-card-{{ $mNum }}"
                    onclick="selectMonthCard({{ $mNum }})"
                    title="Klik untuk melihat rincian barang {{ $bData['nama_bulan'] }} {{ $bData['tahun'] }}"
                >
                    <div class="month-header">
                        <span class="month-name">{{ $bData['nama_bulan'] }}</span>
                        <span class="month-badge-pill">Bulan {{ str_pad($mNum, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="month-nominal">
                        Rp{{ number_format($bData['total_nominal'], 0, ',', '.') }}
                    </div>
                    <div class="month-tx-count">
                        <strong>{{ number_format($bData['count']) }}</strong> pengajuan
                    </div>
                </div>
            @endforeach
        </div>

        <!-- TABEL RINCIAN BARANG BULAN TERPILIH -->
        <div class="section-card" id="rincian-bulanan-section">
            <div class="section-header">
                <div class="section-header-title">
                    <h2>Rincian Barang yang Diajukan</h2>
                    <span class="badge-count" id="active-month-badge">
                        {{ $indonesianMonths[$selectedMonth] }} {{ $selectedYear }}
                    </span>
                </div>
                <div style="font-size: 13px; color: #64748b;">
                    Klik salah satu kartu bulan di atas untuk beralih rincian.
                </div>
            </div>

            <!-- TABEL KONTEN UNTUK SETIAP BULAN DARI 1 S/D 12 -->
            @foreach ($rekapBulanan as $mNum => $bData)
                <div 
                    class="monthly-detail-pane" 
                    id="monthly-detail-table-{{ $mNum }}"
                    style="{{ $selectedMonth == $mNum ? 'display: block;' : 'display: none;' }}"
                >
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;">No.</th>
                                    <th style="width: 140px;">Tanggal Pengajuan</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-center" style="width: 110px;">Jumlah</th>
                                    <th class="text-right">Total Harga</th>
                                    <th style="width: 140px;">Status</th>
                                    <th style="width: 100px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bData['items'] as $item)
                                    @php
                                        $rawStatus = strtolower(trim($item->status));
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

                                        $tgl = '-';
                                        if (!empty($item->tanggal_pengajuan)) {
                                            $tgl = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                        } elseif (!empty($item->created_at)) {
                                            $tgl = $item->created_at->translatedFormat('d M Y');
                                        }

                                        $hargaSatuan = (float) ($item->harga_satuan ?? 0);
                                        $totalHarga = $hargaSatuan * (int) ($item->jumlah ?? 0);
                                    @endphp
                                    <tr>
                                        <td class="text-center" style="color: #64748b; font-weight: 500;">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            <span style="color: #475569;">{{ $tgl }}</span>
                                        </td>
                                        <td>
                                            <div class="item-name-cell">{{ $item->nama_barang }}</div>
                                            @if(!empty($item->nama_staff))
                                                <div class="item-staff-subtitle">Oleh: {{ $item->nama_staff }}</div>
                                            @endif
                                        </td>
                                        <td class="text-right" style="font-weight: 500; color: #334155;">
                                            Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="qty-badge">{{ number_format($item->jumlah) }} unit</span>
                                        </td>
                                        <td class="text-right" style="font-weight: 600; color: #0f172a;">
                                            Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $badgeClass }}">
                                                <span class="status-dot"></span>
                                                {{ $displayStatus }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('rekap.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="tahun" value="{{ $selectedYear }}">
                                                <input type="hidden" name="bulan" value="{{ $mNum }}">
                                                <input type="hidden" name="tab" value="bulanan">
                                                <button type="submit" class="btn-action-delete" title="Hapus pengajuan ini">
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state" style="padding: 36px 20px;">
                                                <div class="empty-icon" style="width: 44px; height: 44px;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <p style="margin-bottom: 0;">Belum ada pengajuan pada bulan {{ $bData['nama_bulan'] }} {{ $bData['tahun'] }}.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right" style="font-size: 14px;">
                                        <strong>Total Nilai Pengajuan ({{ $bData['nama_bulan'] }} {{ $bData['tahun'] }}):</strong>
                                    </td>
                                    <td class="text-right" style="font-size: 15px; color: #2563eb;">
                                        <strong>Rp{{ number_format($bData['total_nominal'], 0, ',', '.') }}</strong>
                                    </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endforeach

        </div>

    </div>


    <!-- ========================================================================= -->
    <!-- TAB 2: REKAP PERIODE BERJALAN (MINGGU / BULAN / TAHUN INI)               -->
    <!-- ========================================================================= -->
    <div class="main-tab-pane {{ $activeTab === 'periode' ? 'active' : '' }}" id="main-pane-periode">

        <!-- 3 KARTU REKAP PERIODE CEPAT -->
        <div class="stats-grid-3">

            <!-- Minggu Ini -->
            <div class="stat-card stat-indigo">
                <div class="stat-content">
                    <span class="stat-label">Minggu Ini</span>
                    <div class="stat-nominal-highlight">Rp{{ number_format($rekapMinggu['total_nominal'], 0, ',', '.') }}</div>
                    <div class="stat-subvalue">
                        <strong>{{ number_format($rekapMinggu['count']) }}</strong> transaksi pengajuan
                    </div>
                </div>
                <div class="stat-icon-wrapper" title="{{ $rekapMinggu['label_periode'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <!-- Bulan Ini -->
            <div class="stat-card stat-purple">
                <div class="stat-content">
                    <span class="stat-label">Bulan Ini</span>
                    <div class="stat-nominal-highlight">Rp{{ number_format($rekapBulan['total_nominal'], 0, ',', '.') }}</div>
                    <div class="stat-subvalue">
                        <strong>{{ number_format($rekapBulan['count']) }}</strong> transaksi pengajuan
                    </div>
                </div>
                <div class="stat-icon-wrapper" title="{{ $rekapBulan['label_periode'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            <!-- Tahun Ini -->
            <div class="stat-card stat-teal">
                <div class="stat-content">
                    <span class="stat-label">Tahun Ini</span>
                    <div class="stat-nominal-highlight">Rp{{ number_format($rekapTahun['total_nominal'], 0, ',', '.') }}</div>
                    <div class="stat-subvalue">
                        <strong>{{ number_format($rekapTahun['count']) }}</strong> transaksi pengajuan
                    </div>
                </div>
                <div class="stat-icon-wrapper" title="{{ $rekapTahun['label_periode'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- TABEL RINCIAN BARANG PERIODE CEPAT -->
        <div class="section-card">
            <div class="section-header">
                <div class="section-header-title">
                    <h2>Rincian Barang yang Diajukan</h2>
                    <span class="badge-count" id="active-quick-period-badge">Minggu Ini</span>
                </div>

                <div class="period-tabs-nav" role="tablist">
                    <button type="button" class="period-tab-btn active" id="quick-tab-btn-minggu" onclick="switchQuickPeriodTab('minggu')">
                        Minggu Ini
                    </button>
                    <button type="button" class="period-tab-btn" id="quick-tab-btn-bulan" onclick="switchQuickPeriodTab('bulan')">
                        Bulan Ini
                    </button>
                    <button type="button" class="period-tab-btn" id="quick-tab-btn-tahun" onclick="switchQuickPeriodTab('tahun')">
                        Tahun Ini
                    </button>
                </div>
            </div>

            <!-- SUB TAB 1: MINGGU INI -->
            <div class="period-tab-content active" id="quick-tab-content-minggu">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">No.</th>
                                <th style="width: 140px;">Tanggal Pengajuan</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-center" style="width: 110px;">Jumlah</th>
                                <th class="text-right">Total Harga</th>
                                <th style="width: 140px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapMinggu['items'] as $item)
                                @php
                                    $rawStatus = strtolower(trim($item->status));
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

                                    $tgl = '-';
                                    if (!empty($item->tanggal_pengajuan)) {
                                        $tgl = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                    } elseif (!empty($item->created_at)) {
                                        $tgl = $item->created_at->translatedFormat('d M Y');
                                    }

                                    $hargaSatuan = (float) ($item->harga_satuan ?? 0);
                                    $totalHarga = $hargaSatuan * (int) ($item->jumlah ?? 0);
                                @endphp
                                <tr>
                                    <td class="text-center" style="color: #64748b; font-weight: 500;">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <span style="color: #475569;">{{ $tgl }}</span>
                                    </td>
                                    <td>
                                        <div class="item-name-cell">{{ $item->nama_barang }}</div>
                                        @if(!empty($item->nama_staff))
                                            <div class="item-staff-subtitle">Oleh: {{ $item->nama_staff }}</div>
                                        @endif
                                    </td>
                                    <td class="text-right" style="font-weight: 500; color: #334155;">
                                        Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="qty-badge">{{ number_format($item->jumlah) }} unit</span>
                                    </td>
                                    <td class="text-right" style="font-weight: 600; color: #0f172a;">
                                        Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $badgeClass }}">
                                            <span class="status-dot"></span>
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state" style="padding: 36px 20px;">
                                            <div class="empty-icon" style="width: 44px; height: 44px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p style="margin-bottom: 0;">Belum ada pengajuan pada periode ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right" style="font-size: 14px;">
                                <strong>Total Nilai Pengajuan (Minggu Ini):</strong>
                                </td>
                                <td class="text-right" style="font-size: 15px; color: #2563eb;">
                                    <strong>Rp{{ number_format($rekapMinggu['total_nominal'], 0, ',', '.') }}</strong>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- SUB TAB 2: BULAN INI -->
            <div class="period-tab-content" id="quick-tab-content-bulan">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">No.</th>
                                <th style="width: 140px;">Tanggal Pengajuan</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-center" style="width: 110px;">Jumlah</th>
                                <th class="text-right">Total Harga</th>
                                <th style="width: 140px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapBulan['items'] as $item)
                                @php
                                    $rawStatus = strtolower(trim($item->status));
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

                                    $tgl = '-';
                                    if (!empty($item->tanggal_pengajuan)) {
                                        $tgl = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                    } elseif (!empty($item->created_at)) {
                                        $tgl = $item->created_at->translatedFormat('d M Y');
                                    }

                                    $hargaSatuan = (float) ($item->harga_satuan ?? 0);
                                    $totalHarga = $hargaSatuan * (int) ($item->jumlah ?? 0);
                                @endphp
                                <tr>
                                    <td class="text-center" style="color: #64748b; font-weight: 500;">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <span style="color: #475569;">{{ $tgl }}</span>
                                    </td>
                                    <td>
                                        <div class="item-name-cell">{{ $item->nama_barang }}</div>
                                        @if(!empty($item->nama_staff))
                                            <div class="item-staff-subtitle">Oleh: {{ $item->nama_staff }}</div>
                                        @endif
                                    </td>
                                    <td class="text-right" style="font-weight: 500; color: #334155;">
                                        Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="qty-badge">{{ number_format($item->jumlah) }} unit</span>
                                    </td>
                                    <td class="text-right" style="font-weight: 600; color: #0f172a;">
                                        Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $badgeClass }}">
                                            <span class="status-dot"></span>
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state" style="padding: 36px 20px;">
                                            <div class="empty-icon" style="width: 44px; height: 44px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p style="margin-bottom: 0;">Belum ada pengajuan pada periode ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right" style="font-size: 14px;">
                                    <strong>Total Nilai Pengajuan (Bulan Ini):</strong>
                                </td>
                                <td class="text-right" style="font-size: 15px; color: #7c3aed;">
                                    <strong>Rp{{ number_format($rekapBulan['total_nominal'], 0, ',', '.') }}</strong>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- SUB TAB 3: TAHUN INI -->
            <div class="period-tab-content" id="quick-tab-content-tahun">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">No.</th>
                                <th style="width: 140px;">Tanggal Pengajuan</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-center" style="width: 110px;">Jumlah</th>
                                <th class="text-right">Total Harga</th>
                                <th style="width: 140px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapTahun['items'] as $item)
                                @php
                                    $rawStatus = strtolower(trim($item->status));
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

                                    $tgl = '-';
                                    if (!empty($item->tanggal_pengajuan)) {
                                        $tgl = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                    } elseif (!empty($item->created_at)) {
                                        $tgl = $item->created_at->translatedFormat('d M Y');
                                    }

                                    $hargaSatuan = (float) ($item->harga_satuan ?? 0);
                                    $totalHarga = $hargaSatuan * (int) ($item->jumlah ?? 0);
                                @endphp
                                <tr>
                                    <td class="text-center" style="color: #64748b; font-weight: 500;">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <span style="color: #475569;">{{ $tgl }}</span>
                                    </td>
                                    <td>
                                        <div class="item-name-cell">{{ $item->nama_barang }}</div>
                                        @if(!empty($item->nama_staff))
                                            <div class="item-staff-subtitle">Oleh: {{ $item->nama_staff }}</div>
                                        @endif
                                    </td>
                                    <td class="text-right" style="font-weight: 500; color: #334155;">
                                        Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="qty-badge">{{ number_format($item->jumlah) }} unit</span>
                                    </td>
                                    <td class="text-right" style="font-weight: 600; color: #0f172a;">
                                        Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $badgeClass }}">
                                            <span class="status-dot"></span>
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state" style="padding: 36px 20px;">
                                            <div class="empty-icon" style="width: 44px; height: 44px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                </svg>
                                            </div>
                                            <p style="margin-bottom: 0;">Belum ada pengajuan pada periode ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right" style="font-size: 14px;">
                                    <strong>Total Nilai Pengajuan (Tahun Ini):</strong>
                                </td>
                                <td class="text-right" style="font-size: 15px; color: #0d9488;">
                                    <strong>Rp{{ number_format($rekapTahun['total_nominal'], 0, ',', '.') }}</strong>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

    </div>

    <!-- SCRIPT CLIENT INTERACTION -->
    <script>
        const monthNames = @json($indonesianMonths);
        const selectedYear = {{ $selectedYear }};

        // Beralih Tab Utama (Rekap Bulanan vs Rekap Periode)
        function switchMainTab(tab) {
            document.querySelectorAll('.main-tab-pane').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.main-tab-btn').forEach(el => el.classList.remove('active'));

            const targetPane = document.getElementById('main-pane-' + tab);
            const targetBtn = document.getElementById('main-tab-btn-' + tab);

            if (targetPane) targetPane.classList.add('active');
            if (targetBtn) targetBtn.classList.add('active');
        }

        // Memilih Bulan dari Kartu Bulan
        function selectMonthCard(monthNum) {
            // Update active state di kartu
            document.querySelectorAll('.month-card').forEach(el => el.classList.remove('active'));
            const activeCard = document.getElementById('month-card-' + monthNum);
            if (activeCard) activeCard.classList.add('active');

            // Update dropdown bulan
            const filterBulan = document.getElementById('filter-bulan');
            if (filterBulan) filterBulan.value = monthNum;

            // Update tabel rincian bulan
            document.querySelectorAll('.monthly-detail-pane').forEach(el => el.style.display = 'none');
            const activeTable = document.getElementById('monthly-detail-table-' + monthNum);
            if (activeTable) activeTable.style.display = 'block';

            // Update badge judul
            const badge = document.getElementById('active-month-badge');
            if (badge && monthNames[monthNum]) {
                badge.textContent = monthNames[monthNum] + ' ' + selectedYear;
            }

            // Scroll halus ke tabel rincian
            const rincianSection = document.getElementById('rincian-bulanan-section');
            if (rincianSection) {
                rincianSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Memilih Bulan dari Dropdown
        function onMonthSelectChange(monthNum) {
            selectMonthCard(parseInt(monthNum));
        }

        // Beralih Tab Periode Cepat (Minggu / Bulan / Tahun Ini)
        function switchQuickPeriodTab(period) {
            document.querySelectorAll('#main-pane-periode .period-tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('#main-pane-periode .period-tab-btn').forEach(el => el.classList.remove('active'));

            const targetContent = document.getElementById('quick-tab-content-' + period);
            const targetBtn = document.getElementById('quick-tab-btn-' + period);
            const badgeLabel = document.getElementById('active-quick-period-badge');

            if (targetContent) targetContent.classList.add('active');
            if (targetBtn) targetBtn.classList.add('active');

            if (badgeLabel) {
                if (period === 'minggu') badgeLabel.textContent = 'Minggu Ini';
                else if (period === 'bulan') badgeLabel.textContent = 'Bulan Ini';
                else if (period === 'tahun') badgeLabel.textContent = 'Tahun Ini';
            }
        }
    </script>

@endsection
