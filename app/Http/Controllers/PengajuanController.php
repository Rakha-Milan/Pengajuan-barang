<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\StatusPengajuanNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengajuans = Pengajuan::orderByDesc('id')->get();

        return view('pengajuan.index', compact('pengajuans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengajuan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'nullable|numeric|min:0',
            'status' => 'nullable|string',
            'nama_staff' => 'nullable|string|max:255',
            'alasan' => 'nullable|string',
            'tanggal_pengajuan' => 'nullable|date',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah.min' => 'Jumlah barang minimal 1 unit.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'harga_satuan.min' => 'Harga satuan tidak boleh bernilai negatif.',
        ]);

        $tanggalPengajuan = $request->filled('tanggal_pengajuan')
            ? $request->tanggal_pengajuan
            : Carbon::now('Asia/Jakarta')->toDateString();
        $user = Auth::user();

        $pengajuan = Pengajuan::create([
            'user_id' => $user?->id,
            'nama_staff' => $request->nama_staff ?: ($user?->name ?? 'Staff Operasional'),
            'nama_barang' => $request->nama_barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan ?? 0,
            'alasan' => $request->alasan ?: 'Kebutuhan operasional kantor',
            'tanggal_pengajuan' => $tanggalPengajuan,
            'status' => $user?->isAdmin() ? ($request->status ?: 'menunggu') : 'menunggu',
        ]);

        User::where('role', 'admin')->get()->each->notify(new PengajuanBaruNotification($pengajuan));

        if (!$user) {
            return redirect()->route('pengajuan.create')->with('success', 'Pengajuan berhasil dikirim!');
        }

        return redirect()->route('pengajuan.index')->with('success', 'Data pengajuan barang berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengajuan $pengajuan)
    {
        return view('pengajuan.show', compact('pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengajuan $pengajuan)
    {
        return view('pengajuan.edit', compact('pengajuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengajuan $pengajuan)
    {
        $statusLama = (string) $pengajuan->status;
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'nullable|numeric|min:0',
            'status' => 'required|string',
            'nama_staff' => 'nullable|string|max:255',
            'alasan' => 'nullable|string',
            'tanggal_pengajuan' => 'nullable|date',
        ]);

        $pengajuan->update([
            'nama_staff' => $request->nama_staff ?: $pengajuan->nama_staff,
            'nama_barang' => $request->nama_barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan ?? $pengajuan->harga_satuan ?? 0,
            'alasan' => $request->alasan ?: $pengajuan->alasan,
            'tanggal_pengajuan' => $request->tanggal_pengajuan ?: $pengajuan->tanggal_pengajuan,
            'status' => $request->status,
        ]);

        if ($statusLama !== (string) $pengajuan->status && $pengajuan->user) {
            $pengajuan->user->notify(new StatusPengajuanNotification($pengajuan, $statusLama, (string) $pengajuan->status));
        }

        return redirect()->route('pengajuan.index')->with('success', 'Data pengajuan barang berhasil diperbarui!');
    }

    /**
     * Approve or reject a pending request without editing its other details.
     */
    public function updateStatus(Request $request, Pengajuan $pengajuan)
    {
        $validated = $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
            'pesan' => 'required_if:status,Disetujui|nullable|string|max:1000',
        ]);

        $statusLama = (string) $pengajuan->status;
        if (!in_array(strtolower(trim($statusLama)), ['menunggu', 'menunggu diproses', 'pending'], true)) {
            return redirect()->route('dashboard')->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan->update(['status' => $validated['status']]);

        if ($pengajuan->user) {
            $pengajuan->user->notify(new StatusPengajuanNotification(
                $pengajuan,
                $statusLama,
                (string) $pengajuan->status,
                $validated['pesan'] ?? null
            ));

            $message = $validated['status'] === 'Disetujui'
                ? 'Pengajuan disetujui dan pesan berhasil dikirim ke pemohon.'
                : 'Pengajuan berhasil ditolak dan pemohon telah diberi notifikasi.';
        } else {
            $message = 'Status pengajuan berhasil diperbarui, tetapi pemohon tidak memiliki akun untuk menerima notifikasi.';
        }

        return redirect()->route('dashboard')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Pengajuan $pengajuan)
    {
        $pengajuan->delete();

        if ($request->routeIs('rekap.destroy')) {
            return redirect()->route('rekap.index', $request->only(['tahun', 'bulan', 'tab']))
                ->with('success', 'Data pengajuan barang berhasil dihapus!');
        }

        return redirect()->route('pengajuan.index')->with('success', 'Data pengajuan barang berhasil dihapus!');
    }

}
