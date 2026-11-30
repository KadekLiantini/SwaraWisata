<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Destinasi;
use Illuminate\Database\Seeder;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        // Admin & wisatawan
        $this->akun('admin', 'admin12345', Akun::ROLE_ADMIN);
        $this->akun('wisatawan1', 'password', Akun::ROLE_WISATAWAN);
        $this->akun('wisatawan2', 'password', Akun::ROLE_WISATAWAN);

        // DIUBAH: pengelola terhubung ke destinasi yang ada di DestinasiSeeder (satu akun, satu destinasi)
        $pengelola = [
            'pengelola_tamblingan' => 'Danau Tamblingan',
            'pengelola_pandawa'    => 'Pantai Pandawa',
            'pengelola_tanahlot'   => 'Tanah Lot',
        ];

        foreach ($pengelola as $username => $namaDestinasi) {
            // firstOrFail: seeding langsung berhenti bila nama destinasi salah ketik, jadi tidak ada pengelola tanpa destinasi
            $destinasi = Destinasi::where('nama', $namaDestinasi)->firstOrFail();

            $this->akun($username, 'password', Akun::ROLE_PENGELOLA, $destinasi->id_destinasi);
        }
    }

    /** updateOrCreate: aman bila "php artisan db:seed" dijalankan lebih dari sekali (username unik tidak bentrok). */
    private function akun(string $username, string $password, string $role, ?int $idDestinasi = null): void
    {
        Akun::updateOrCreate(
            ['username' => $username],
            ['password' => $password, 'role' => $role, 'id_destinasi' => $idDestinasi], // password di-hash otomatis oleh cast model Akun
        );
    }
}