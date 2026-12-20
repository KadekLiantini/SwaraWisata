<?php

namespace Database\Factories;

use App\Models\RiwayatPenanganan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatPenanganan>
 */
class RiwayatPenangananFactory extends Factory
{
    protected $model = RiwayatPenanganan::class;

    public function definition(): array
    {
        return [
            'jenis_tindakan' => RiwayatPenanganan::TINDAK_LANJUT,
            'deskripsi'      => fake()->sentence(12),
        ];
    }

    public function penyelesaian(): static
    {
        return $this->state(fn () => [
            'jenis_tindakan' => RiwayatPenanganan::PENYELESAIAN,
            'deskripsi'      => 'Perbaikan selesai dilakukan dan sudah diperiksa di lokasi.',
        ]);
    }
}