<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard dengan ringkasan status & 5 aktivitas terbaru.
     */
    public function index()
    {
        $query = Pengajuan::query();

        // 1. Empat Kartu Statistik Utama
        $totalPengajuan = (clone $query)->count();

        $menungguDiproses = (clone $query)->whereRaw('LOWER(status) IN (?, ?, ?)', [
            'menunggu',
            'menunggu diproses',
            'pending',
        ])->count();

        $sedangDiproses = (clone $query)->whereRaw('LOWER(status) IN (?, ?, ?)', [
            'sedang diproses',
            'proses',
            'in progress',
        ])->count();

        $selesai = (clone $query)->whereRaw('LOWER(status) IN (?, ?, ?)', [
            'selesai',
            'disetujui',
            'approved',
        ])->count();

        // 2. Maks 5 Aktivitas Pengajuan Terbaru
        $pengajuanTerbaru = $query->orderByDesc('id')->take(5)->get();

        return view('dashboard', compact(
            'totalPengajuan',
            'menungguDiproses',
            'sedangDiproses',
            'selesai',
            'pengajuanTerbaru'
        ));
    }
}
