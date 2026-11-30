<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Destinasi;
use App\Models\KategoriKerusakan;
use App\Models\Laporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
    
class LaporanDemoSeeder extends Seeder
{
    public function run(): void
    {
        $pelapor = Akun::where('role', Akun::ROLE_WISATAWAN)->get();
        $kategori = KategoriKerusakan::pluck('id_kategori_kerusakan');

        // DIUBAH: nama harus sama persis dengan DestinasiSeeder.
        // 3 destinasi teratas punya akun pengelola di AkunSeeder; jumlah berbeda agar grafik Top 3 berurutan.
        $bobot = [
            'Tanah Lot'        => 6,
            'Pantai Pandawa'   => 4,
            'Danau Tamblingan' => 3,
            'Pantai Sanur'     => 2,
            'Danau Batur'      => 1,
        ];

        // BARU: judul contoh agar tampilan demo lebih realistis
        $contohJudul = [
            'Pagar pembatas kayu patah',
            'Toilet umum tidak berfungsi',
            'Papan petunjuk arah hilang',
            'Lampu penerangan jalan setapak mati',
            'Tempat sampah rusak dan penuh',
            'Anak tangga batu retak dan licin',
        ];

        $pathFoto = $this->siapkanFotoContoh(); // BARU

        foreach ($bobot as $namaDestinasi => $jumlah) {
            $destinasi = Destinasi::where('nama', $namaDestinasi)->firstOrFail(); // DIUBAH: error jelas bila salah ketik

            for ($i = 1; $i <= $jumlah; $i++) {
                $laporan = Laporan::create([
                    'id_akun'               => $pelapor->random()->id_akun,
                    'id_destinasi'          => $destinasi->id_destinasi,
                    'id_kategori_kerusakan' => $kategori->random(),
                    'judul'                 => $contohJudul[($i - 1) % count($contohJudul)],
                    'deskripsi'             => "Data demo: ditemukan kerusakan fasilitas di {$namaDestinasi} yang dapat membahayakan pengunjung.",
                    'lokasi_spesifik'       => 'Dekat pintu masuk',
                ]);

                $laporan->foto()->create(['path' => $pathFoto]); // DIUBAH
            }
        }
    }

    /**
     * BARU: salin foto pertama di database/seeders/foto/laporan ke storage, lalu kembalikan path-nya.
     * Ekstensi apa pun (jpg/png/webp) otomatis cocok, jadi tidak salah lagi seperti contoh.jpg vs contoh.png.
     */
    private function siapkanFotoContoh(): string
    {
        $folder = database_path('seeders/foto/laporan');
        $foto = File::isDirectory($folder) ? collect(File::files($folder))->first() : null;

        if (! $foto) {
            $this->command?->warn('Foto contoh laporan belum ada. Taruh satu gambar di database/seeders/foto/laporan/.');

            return 'laporan/contoh.png';
        }

        $path = 'laporan/'.$foto->getFilename();
        Storage::disk('public')->put($path, File::get($foto->getPathname()));

        return $path;
    }
}