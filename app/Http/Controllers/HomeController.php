<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\KategoriKerusakan;
use App\Models\Laporan;
use App\Models\RiwayatPenanganan;
use Illuminate\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Landing page publik (aturan bisnis no. 1, IPO "Menjelajahi Homepage"):
     * informasi website, statistik, Top 3 destinasi, dan pratinjau laporan.
     */
    public function __invoke(Request $request): View
    {
        $statistik = [
            'total'     => Laporan::count(),
            'selesai'   => Laporan::where('status', Laporan::STATUS_SELESAI)->count(),
            'destinasi' => Destinasi::active()->count(),
        ];

        // filter periode untuk Top 3 ("semua" atau "30-hari")
        $periode = $request->query('periode') === '30-hari' ? '30-hari' : 'semua';
        $batasWaktu = $periode === '30-hari' ? now()->subDays(30) : null;
        $filterPeriode = fn ($q) => $q->when($batasWaktu, fn ($q) => $q->where('created_at', '>=', $batasWaktu));

        // Top 3 destinasi aktif dengan jumlah laporan terbanyak
        $top3 = Destinasi::active()
            ->with('kecamatan.kabupaten')
            ->whereHas('laporan', $filterPeriode) 
            ->withCount([
                'laporan' => $filterPeriode,
                'laporan as selesai_count' => fn ($q) => $filterPeriode($q->where('status', Laporan::STATUS_SELESAI)), // DIUBAH
                'laporan as proses_count'  => fn ($q) => $filterPeriode($q->where('status', Laporan::STATUS_DITINDAKLANJUTI)), // DIUBAH
            ])
            ->orderByDesc('laporan_count')
            ->take(3)
            ->get();

        // kategori kerusakan terbanyak per destinasi, sesuai periode
        $top3->each(function ($destinasi) use ($filterPeriode) {
            $teratas = Laporan::query()
                ->where('id_destinasi', $destinasi->id_destinasi)
                ->tap($filterPeriode)
                ->selectRaw('id_kategori_kerusakan, COUNT(*) as jumlah')
                ->groupBy('id_kategori_kerusakan')
                ->orderByDesc('jumlah')
                ->first();

            $destinasi->fasilitas_terbanyak = $teratas
                ? KategoriKerusakan::find($teratas->id_kategori_kerusakan)?->nama
                : null;
        });

        $maksLaporan = max(1, (int) $top3->max('laporan_count'));

        // 4 laporan terbaru untuk pratinjau (tanpa deskripsi lengkap)
        $laporanTerbaru = Laporan::with(['destinasi', 'kategoriKerusakan', 'foto'])
            ->latest()
            ->take(4)
            ->get();

        // Pembaruan penanganan terbaru dari pengelola, untuk kartu di hero
        $pembaruanTerakhir = RiwayatPenanganan::with('laporan')
            ->whereHas('laporan')
            ->latest()
            ->first();

        return view('pages.home', compact('statistik', 'top3', 'maksLaporan', 'laporanTerbaru', 'pembaruanTerakhir', 'periode'));
    }
}