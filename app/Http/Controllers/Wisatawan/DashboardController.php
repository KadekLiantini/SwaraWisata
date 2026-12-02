<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\Destinasi;
use App\Models\Kabupaten;
use App\Models\KategoriWisata;
use App\Models\Laporan;
use App\Models\RiwayatPenanganan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Akun $akun */
        $akun = auth()->user();

        // Ringkasan laporan wisatawan
        $laporanSaya = $akun->laporan();

        $totalLaporan = (clone $laporanSaya)->count();

        $menungguLaporan = (clone $laporanSaya)
            ->whereIn('status', [
                Laporan::STATUS_BELUM_DILIHAT,
                Laporan::STATUS_DILIHAT,
            ])->count();

        $ditindaklanjuti = (clone $laporanSaya)
            ->where('status', Laporan::STATUS_DITINDAKLANJUTI)
            ->count();

        $selesai = (clone $laporanSaya)
            ->where('status', Laporan::STATUS_SELESAI)
            ->count();

        // Pencarian dan filter destinasi
        $queryDestinasi = Destinasi::active()
            ->with([
                'kecamatan.kabupaten',
                'kategoriWisata',
            ])
            ->withCount('laporan')
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('nama', 'like', '%' . $request->cari . '%');
            })
            ->when($request->filled('kabupaten'), function ($query) use ($request) {
                $query->whereHas('kecamatan', function ($q) use ($request) {
                    $q->where('id_kabupaten', $request->kabupaten);
                });
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('id_kategori_wisata', $request->kategori);
            });

        // Urutkan destinasi berdasarkan jumlah laporan terbanyak
        $queryDestinasi->orderByDesc('laporan_count');

        $destinasi = $queryDestinasi
            ->paginate(6)
            ->withQueryString();

        // Data pilihan filter
        $kabupaten = Kabupaten::orderBy('nama')->get();
        $kategoriWisata = KategoriWisata::orderBy('nama')->get();

        // Pembaruan laporan yang sudah dilihat pengelola
        $laporanDilihat = Laporan::with('destinasi')
            ->where('id_akun', $akun->id_akun)
            ->whereNotNull('dilihat_pada')
            ->get()
            ->map(fn ($laporan) => (object) [
                'jenis_tindakan' => 'dilihat',
                'laporan' => $laporan,
                'deskripsi' => 'Pengelola telah melihat laporan Anda.',
                'created_at' => $laporan->dilihat_pada,
            ]);

        // Pembaruan tindak lanjut dan penyelesaian
        $riwayatPenanganan = RiwayatPenanganan::with([
                'laporan.destinasi',
            ])
            ->whereHas('laporan', function ($query) use ($akun) {
                $query->where('id_akun', $akun->id_akun);
            })
            ->get();

        // Gabungkan dan urutkan seluruh pembaruan
        $semuaPembaruan = $laporanDilihat
            ->concat($riwayatPenanganan)
            ->sortByDesc('created_at')
            ->values();

        // Pagination pembaruan: 5 card per halaman
        $perHalaman = 5;
        $halaman = LengthAwarePaginator::resolveCurrentPage('pembaruan_page');

        $pembaruan = new LengthAwarePaginator(
            $semuaPembaruan->forPage($halaman, $perHalaman)->values(),
            $semuaPembaruan->count(),
            $perHalaman,
            $halaman,
            [
                'path' => $request->url(),
                'pageName' => 'pembaruan_page',
                'query' => $request->query(),
            ]
        );

        // Kembalikan halaman dashboard
        return view('wisatawan.beranda', compact(
            'akun',
            'totalLaporan',
            'menungguLaporan',
            'ditindaklanjuti',
            'selesai',
            'destinasi',
            'kabupaten',
            'kategoriWisata',
            'pembaruan',
        ));
    }
}
