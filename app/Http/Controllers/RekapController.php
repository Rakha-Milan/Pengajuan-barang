<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    /**
     * Tampilkan halaman Rekap Pengajuan & Estimasi Nilai:
     * 1. Rekap periode cepat (Minggu Ini, Bulan Ini, Tahun Ini)
     * 2. Rekap bulanan Januari s/d Desember untuk tahun yang dipilih beserta rincian barangnya
     */
    public function index(Request $request)
    {
        $nowJakarta = Carbon::now('Asia/Jakarta');

        // ==================== 1. REKAP PERIODE CEPAT ====================
        // Minggu Ini: Senin 00:00 sampai Minggu 23:59
        $startOfWeek = $nowJakarta->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
        $endOfWeek = $nowJakarta->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();

        // Bulan Ini: Tanggal 1 sampai akhir bulan berjalan
        $startOfMonth = $nowJakarta->copy()->startOfMonth()->toDateString();
        $endOfMonth = $nowJakarta->copy()->endOfMonth()->toDateString();

        // Tahun Ini: 1 Januari sampai 31 Desember tahun berjalan
        $startOfYear = $nowJakarta->copy()->startOfYear()->toDateString();
        $endOfYear = $nowJakarta->copy()->endOfYear()->toDateString();

        $getItemsForRange = function ($startDate, $endDate) {
            return Pengajuan::approved()->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal_pengajuan', [$startDate, $endDate])
                  ->orWhere(function ($sub) use ($startDate, $endDate) {
                      $sub->whereNull('tanggal_pengajuan')
                          ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                  });
            })
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id')
            ->get();
        };

        $itemsMinggu = $getItemsForRange($startOfWeek, $endOfWeek);
        $itemsBulan = $getItemsForRange($startOfMonth, $endOfMonth);
        $itemsTahun = $getItemsForRange($startOfYear, $endOfYear);

        $rekapMinggu = [
            'count' => $itemsMinggu->count(),
            'total_nominal' => $itemsMinggu->sum(fn ($i) => (float) ($i->harga_satuan ?? 0) * (int) ($i->jumlah ?? 0)),
            'items' => $itemsMinggu,
            'label_periode' => Carbon::parse($startOfWeek)->translatedFormat('d M Y') . ' - ' . Carbon::parse($endOfWeek)->translatedFormat('d M Y'),
        ];

        $rekapBulan = [
            'count' => $itemsBulan->count(),
            'total_nominal' => $itemsBulan->sum(fn ($i) => (float) ($i->harga_satuan ?? 0) * (int) ($i->jumlah ?? 0)),
            'items' => $itemsBulan,
            'label_periode' => $nowJakarta->translatedFormat('F Y'),
        ];

        $rekapTahun = [
            'count' => $itemsTahun->count(),
            'total_nominal' => $itemsTahun->sum(fn ($i) => (float) ($i->harga_satuan ?? 0) * (int) ($i->jumlah ?? 0)),
            'items' => $itemsTahun,
            'label_periode' => 'Tahun ' . $nowJakarta->year,
        ];

        // ==================== 2. REKAP BULANAN (JANUARI - DESEMBER PER TAHUN) ====================
        // Ambil daftar tahun unik yang ada di database
        $yearsInDb = Pengajuan::approved()
            ->selectRaw('DISTINCT YEAR(COALESCE(tanggal_pengajuan, created_at)) as yr')
            ->pluck('yr')
            ->filter()
            ->map(fn ($y) => (int) $y)
            ->toArray();

        $currentYear = (int) $nowJakarta->year;
        if (!in_array($currentYear, $yearsInDb)) {
            $yearsInDb[] = $currentYear;
        }
        rsort($yearsInDb);

        // Tahun dan bulan yang dipilih
        $selectedYear = (int) $request->input('tahun', $currentYear);
        if (!in_array($selectedYear, $yearsInDb)) {
            $selectedYear = $currentYear;
        }

        $selectedMonth = (int) $request->input('bulan', $nowJakarta->month);
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = (int) $nowJakarta->month;
        }

        $indonesianMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Ambil data pengajuan untuk tahun yang dipilih
        $pengajuansInYear = Pengajuan::approved()->where(function ($q) use ($selectedYear) {
            $q->whereYear('tanggal_pengajuan', $selectedYear)
              ->orWhere(function ($sub) use ($selectedYear) {
                  $sub->whereNull('tanggal_pengajuan')
                      ->whereYear('created_at', $selectedYear);
              });
        })
        ->orderByDesc('tanggal_pengajuan')
        ->orderByDesc('id')
        ->get();

        // Bentuk 12 bulan dari Januari sampai Desember
        $rekapBulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthItems = $pengajuansInYear->filter(function ($item) use ($m, $selectedYear) {
                $date = $item->tanggal_pengajuan ? Carbon::parse($item->tanggal_pengajuan) : $item->created_at;
                return $date && (int) $date->year === (int) $selectedYear && (int) $date->month === (int) $m;
            })->values();

            $rekapBulanan[$m] = [
                'bulan_angka' => $m,
                'nama_bulan' => $indonesianMonths[$m],
                'tahun' => $selectedYear,
                'count' => $monthItems->count(),
                'total_nominal' => $monthItems->sum(fn ($i) => (float) ($i->harga_satuan ?? 0) * (int) ($i->jumlah ?? 0)),
                'items' => $monthItems,
            ];
        }

        // Tentukan tab utama yang aktif ('bulanan' atau 'periode')
        $activeTab = $request->input('tab', 'bulanan');
        if (!in_array($activeTab, ['bulanan', 'periode'])) {
            $activeTab = 'bulanan';
        }

        return view('rekap.index', compact(
            'rekapMinggu',
            'rekapBulan',
            'rekapTahun',
            'yearsInDb',
            'selectedYear',
            'selectedMonth',
            'indonesianMonths',
            'rekapBulanan',
            'activeTab'
        ));
    }
}
