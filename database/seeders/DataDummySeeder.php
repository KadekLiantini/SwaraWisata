<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Destinasi;
use App\Models\FotoLaporan;
use App\Models\FotoRiwayat;
use App\Models\Komentar;
use App\Models\Laporan;
use App\Models\PengajuanDestinasi;
use App\Models\RiwayatPenanganan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DataDummySeeder extends Seeder
{
    public function run(): void
    {
        // Seed tetap supaya hasil sama di semua mesin
        fake()->seed(1234);

        // 1. Akun wisatawan sebagai pelapor
        Akun::factory()->count(15)->create();

        // 2. Laporan dengan status beragam
        Laporan::factory()->count(20)->create();
        Laporan::factory()->dilihat()->count(8)->create();
        Laporan::factory()->ditindaklanjuti()->count(10)->create();
        Laporan::factory()->selesai()->count(10)->create();

        // 3. Akun pengelola untuk destinasi yang punya laporan tetapi belum punya pengelola
        $sudahAdaPengelola = Akun::whereNotNull('id_destinasi')->pluck('id_destinasi');

        Destinasi::whereIn('id_destinasi', Laporan::distinct()->pluck('id_destinasi'))
            ->whereNotIn('id_destinasi', $sudahAdaPengelola)
            ->get()
            ->each(function ($destinasi) {
                Akun::create([
                    'username'     => Str::limit('pengelola_' . Str::slug($destinasi->nama, '_'), 50, ''),
                    'password'     => 'password',
                    'role'         => Akun::ROLE_PENGELOLA,
                    'id_destinasi' => $destinasi->id_destinasi,
                ]);
            });

        // 4. Riwayat penanganan sesuai status, ditulis oleh pengelola dari destinasi laporan tersebut
        $pengelolaDi = fn ($laporan) => Akun::where('role', Akun::ROLE_PENGELOLA)
            ->where('id_destinasi', $laporan->id_destinasi)
            ->value('id_akun');

        Laporan::where('status', Laporan::STATUS_DITINDAKLANJUTI)
            ->doesntHave('riwayat')
            ->get()
            ->each(function ($laporan) use ($pengelolaDi) {
                RiwayatPenanganan::factory()->create([
                    'id_laporan'     => $laporan->id_laporan,
                    'id_akun'        => $pengelolaDi($laporan),
                    'jenis_tindakan' => RiwayatPenanganan::TINDAK_LANJUT,
                    'created_at'     => $laporan->created_at->copy()->addDay(),
                ]);
            });

        Laporan::where('status', Laporan::STATUS_SELESAI)
            ->doesntHave('riwayat')
            ->get()
            ->each(function ($laporan) use ($pengelolaDi) {
                $waktu = $laporan->created_at->copy()->addDay();

                RiwayatPenanganan::factory()->create([
                    'id_laporan'     => $laporan->id_laporan,
                    'id_akun'        => $pengelolaDi($laporan),
                    'jenis_tindakan' => RiwayatPenanganan::TINDAK_LANJUT,
                    'created_at'     => $waktu,
                ]);

                RiwayatPenanganan::factory()->penyelesaian()->create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_akun'    => $pengelolaDi($laporan),
                    'created_at' => $waktu->copy()->addDays(2),
                ]);
            });

        // 5. Foto untuk riwayat penanganan
        $daftarFotoRiwayat = array_merge(
            Storage::disk('public')->files('foto-riwayat'),
            Storage::disk('public')->files('laporan'),
        );

        if (! empty($daftarFotoRiwayat)) {
            RiwayatPenanganan::doesntHave('foto')->get()->each(function ($riwayat) use ($daftarFotoRiwayat) {
                FotoRiwayat::create([
                    'id_riwayat' => $riwayat->id_riwayat,
                    'path'       => fake()->randomElement($daftarFotoRiwayat),
                ]);
            });
        }

        // 6. Foto untuk laporan yang belum punya foto
        $daftarFoto = Storage::disk('public')->files('laporan');

        if (empty($daftarFoto)) {
            $this->command->warn('Folder storage/app/public/laporan kosong, foto laporan tidak dipasang.');
        } else {
            Laporan::doesntHave('foto')->get()->each(function ($laporan) use ($daftarFoto) {
                FotoLaporan::create([
                    'id_laporan' => $laporan->id_laporan,
                    'path'       => fake()->randomElement($daftarFoto),
                ]);
            });
        }

        // 7. Pengajuan destinasi dari wisatawan
        PengajuanDestinasi::factory()->count(8)->create();
        PengajuanDestinasi::factory()->disetujui()->count(4)->create();
        PengajuanDestinasi::factory()->ditolak()->count(2)->create();

        // 8. Komentar wisatawan pada setiap riwayat penanganan
        RiwayatPenanganan::all()->each(function ($riwayat) {
            Komentar::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create(['id_riwayat' => $riwayat->id_riwayat]);
        });

        // 9. Balasan pengelola untuk sekitar 60% komentar wisatawan
        Komentar::whereNull('id_parent')->get()->each(function ($induk) {
            if (fake()->boolean(60)) {
                Komentar::factory()->balasanUntuk($induk)->create();
            }
        });
    }
}