<?php

namespace Database\Factories;

use App\Models\Akun;
use App\Models\Destinasi;
use App\Models\KategoriKerusakan;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laporan>
 */
class LaporanFactory extends Factory
{
    
    protected $model = Laporan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_akun'               => Akun::where('role', Akun::ROLE_WISATAWAN)->inRandomOrder()->value('id_akun'),
            'id_destinasi'          => Destinasi::inRandomOrder()->value('id_destinasi'),
            'id_kategori_kerusakan' => KategoriKerusakan::inRandomOrder()->value('id_kategori_kerusakan'),

            'judul'           => fake()->sentence(4),
            'lokasi_spesifik' => fake()->randomElement(['Area parkir', 'Toilet umum', 'Jalur pejalan kaki', 'Gazebo', 'Pos keamanan']),
            'deskripsi'       => fake()->paragraph(),
            'status'          => Laporan::STATUS_BELUM_DILIHAT,
            'created_at'      => fake()->dateTimeBetween('-60 days', 'now'),
        ];
    }

    private function waktuDilihat(array $atribut): Carbon
    {
        // Dilihat 1 sampai 12 jam setelah laporan dikirim, tidak melewati waktu sekarang
        return Carbon::parse($atribut['created_at'])
            ->addHours(fake()->numberBetween(1, 12))
            ->min(now());
    }

    public function dilihat(): static
    {
        return $this->state(fn (array $atribut) => [
            'status'       => Laporan::STATUS_DILIHAT,
            'dilihat_pada' => $this->waktuDilihat($atribut),
        ]);
    }

    public function ditindaklanjuti(): static
    {
        return $this->state(fn (array $atribut) => [
            'status'       => Laporan::STATUS_DITINDAKLANJUTI,
            'dilihat_pada' => $this->waktuDilihat($atribut),
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn (array $atribut) => [
            'status'       => Laporan::STATUS_SELESAI,
            'dilihat_pada' => $this->waktuDilihat($atribut),
        ]);
    }
}