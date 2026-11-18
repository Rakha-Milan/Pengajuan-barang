@extends('layouts.app')

@section('title', 'Tambah Pengajuan - Sistem Pengajuan Barang')
@section('header-title', 'Tambah Pengajuan')
@section('header-subtitle', auth()->check() ? 'Tambahkan data pengajuan barang baru.' : 'Isi form ini untuk mengajukan barang. Login tidak diperlukan.')

@section('content')

    <div class="form-card">
        <h2 class="form-card-title">Form Pengajuan Barang</h2>

        @if ($errors->any())
            <div class="alert-danger">
                <div>
                    <strong>Terjadi kesalahan pengisian form:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('pengajuan.store') }}" method="POST">
            @csrf

            <!-- Input Nama Barang -->
            <div class="form-group">
                <label for="nama_barang" class="form-label">
                    Nama Barang <span class="required-mark">*</span>
                </label>
                <input 
                    type="text" 
                    id="nama_barang" 
                    name="nama_barang" 
                    value="{{ old('nama_barang') }}"
                    class="form-input @error('nama_barang') is-invalid @enderror"
                    placeholder="Contoh: Kertas HVS A4, Tinta Printer, Kursi Kantor"
                    required
                >
                @error('nama_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Jumlah -->
            <div class="form-group">
                <label for="jumlah" class="form-label">
                    Jumlah (Unit / Pcs) <span class="required-mark">*</span>
                </label>
                <input 
                    type="number" 
                    id="jumlah" 
                    name="jumlah" 
                    min="1"
                    value="{{ old('jumlah', 1) }}"
                    class="form-input @error('jumlah') is-invalid @enderror"
                    placeholder="Masukkan jumlah yang dibutuhkan"
                    required
                >
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Harga Satuan -->
            <div class="form-group">
                <label for="harga_satuan" class="form-label">
                    Harga Satuan (Rp)
                </label>
                <input 
                    type="number" 
                    id="harga_satuan" 
                    name="harga_satuan" 
                    min="0"
                    step="any"
                    value="{{ old('harga_satuan', 0) }}"
                    class="form-input @error('harga_satuan') is-invalid @enderror"
                    placeholder="Contoh: 55000"
                >
                <div class="form-help">Estimasi harga per unit barang.</div>
                @error('harga_satuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Tanggal Pengajuan -->
            <div class="form-group">
                <label for="tanggal_pengajuan" class="form-label">
                    Tanggal Pengajuan
                </label>
                <input 
                    type="date" 
                    id="tanggal_pengajuan" 
                    name="tanggal_pengajuan" 
                    value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                    class="form-input @error('tanggal_pengajuan') is-invalid @enderror"
                >
                <div class="form-help">Waktu lokal pencatatan pengajuan barang.</div>
                @error('tanggal_pengajuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Nama Pengaju (Staff) -->
            <div class="form-group">
                <label for="nama_staff" class="form-label">
                    Nama Staff Pengaju
                </label>
                <input 
                    type="text" 
                    id="nama_staff" 
                    name="nama_staff" 
                    value="{{ old('nama_staff', 'Staff Operasional') }}"
                    class="form-input @error('nama_staff') is-invalid @enderror"
                    placeholder="Nama staf atau divisi yang mengajukan"
                >
                @error('nama_staff')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if(auth()->check() && auth()->user()->isAdmin())
            <!-- Input Status Awal -->
            <div class="form-group">
                <label for="status" class="form-label">
                    Status Pengajuan
                </label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="menunggu" {{ old('status', 'menunggu') == 'menunggu' ? 'selected' : '' }}>Menunggu Diproses</option>
                    <option value="Disetujui" {{ old('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui / Selesai</option>
                    <option value="Ditolak" {{ old('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            @endif

            <!-- Input Keterangan / Alasan -->
            <div class="form-group">
                <label for="alasan" class="form-label">
                    Keterangan / Alasan Kebutuhan
                </label>
                <textarea 
                    id="alasan" 
                    name="alasan" 
                    rows="3" 
                    class="form-textarea @error('alasan') is-invalid @enderror"
                    placeholder="Jelaskan secara singkat tujuan pengadaan barang ini..."
                >{{ old('alasan') }}</textarea>
                @error('alasan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Pengajuan</span>
                </button>

                @auth
                <a href="{{ route('pengajuan.index') }}" class="btn-secondary">
                    <span>Kembali</span>
                </a>
                @endauth
            </div>

        </form>
    </div>

@endsection
