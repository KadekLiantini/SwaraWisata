<?php

namespace Database\Factories;

use App\Models\Akun;
use App\Models\KategoriWisata;
use App\Models\Kecamatan;
use App\Models\PengajuanDestinasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengajuanDestinasi>
 */
class PengajuanDestinasiFactory extends Factory
{
    protected $model = PengajuanDestinasi::class;

    public function definition(): array
    {
        return [
            'id_akun'            => Akun::where('role', Akun::ROLE_WISATAWAN)->inRandomOrder()->value('id_akun'),
            'id_kecamatan'       => Kecamatan::inRandomOrder()->value('id_kecamatan'),
            'id_kategori_wisata' => KategoriWisata::inRandomOrder()->value('id_kategori_wisata'),
            'nama_lokasi'        => fake()->randomElement(['Pantai', 'Air Terjun', 'Danau', 'Bukit', 'Pura']) . ' ' . fake()->unique()->firstName(),
            'link_maps'          => 'https://maps.google.com/?q=' . fake()->randomFloat(4, -8.80, -8.10) . ',' . fake()->randomFloat(4, 115.00, 115.70),
            'status'             => 'menunggu_verifikasi', // sesuaikan dengan nilai status di migrasi
            'created_at'         => fake()->dateTimeBetween('-90 days', 'now'),
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => [
            'status'            => 'disetujui',
            'diverifikasi_pada' => now(),
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => ['status' => 'ditolak']);
    }
}