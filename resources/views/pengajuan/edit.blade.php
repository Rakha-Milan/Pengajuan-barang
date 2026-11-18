@extends('layouts.app')

@section('title', 'Ubah Pengajuan - Sistem Pengajuan Barang')
@section('header-title', 'Edit Pengajuan')
@section('header-subtitle', 'Perbarui informasi data pengajuan barang kantor.')

@section('content')

    <div class="form-card">
        <h2 class="form-card-title">Edit Pengajuan Barang</h2>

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

        <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Input Nama Barang -->
            <div class="form-group">
                <label for="nama_barang" class="form-label">
                    Nama Barang <span class="required-mark">*</span>
                </label>
                <input 
                    type="text" 
                    id="nama_barang" 
                    name="nama_barang" 
                    value="{{ old('nama_barang', $pengajuan->nama_barang) }}"
                    class="form-input @error('nama_barang') is-invalid @enderror"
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
                    value="{{ old('jumlah', $pengajuan->jumlah) }}"
                    class="form-input @error('jumlah') is-invalid @enderror"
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
                    value="{{ old('harga_satuan', $pengajuan->harga_satuan ?? 0) }}"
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
                    value="{{ old('tanggal_pengajuan', !empty($pengajuan->tanggal_pengajuan) ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->toDateString() : '') }}"
                    class="form-input @error('tanggal_pengajuan') is-invalid @enderror"
                >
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
                    value="{{ old('nama_staff', $pengajuan->nama_staff) }}"
                    class="form-input @error('nama_staff') is-invalid @enderror"
                >
                @error('nama_staff')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Status -->
            <div class="form-group">
                <label for="status" class="form-label">
                    Status Pengajuan
                </label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    @php $currStatus = strtolower($pengajuan->status); @endphp
                    <option value="menunggu" {{ old('status', $currStatus) == 'menunggu' ? 'selected' : '' }}>Menunggu Diproses</option>
                    <option value="Disetujui" {{ old('status', $pengajuan->status) == 'Disetujui' || old('status', $currStatus) == 'selesai' ? 'selected' : '' }}>Disetujui / Selesai</option>
                    <option value="Ditolak" {{ old('status', $pengajuan->status) == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                >{{ old('alasan', $pengajuan->alasan) }}</textarea>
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
                    <span>Perbarui Pengajuan</span>
                </button>

                <a href="{{ route('pengajuan.index') }}" class="btn-secondary">
                    <span>Kembali</span>
                </a>
            </div>

        </form>
    </div>

@endsection
