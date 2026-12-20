<?php

namespace Database\Factories;

use App\Models\Akun;
use App\Models\Komentar;
use App\Models\RiwayatPenanganan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Komentar>
 */
class KomentarFactory extends Factory
{
    protected $model = Komentar::class;

    public function definition(): array
    {
        return [
            'id_riwayat' => RiwayatPenanganan::inRandomOrder()->value('id_riwayat'),
            'id_akun'    => Akun::where('role', Akun::ROLE_WISATAWAN)->inRandomOrder()->value('id_akun'),
            'isi'        => fake()->sentence(10),
            'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    // Pemakaian: Komentar::factory()->balasanUntuk($komentarWisatawan)->create()
    public function balasanUntuk(Komentar $induk): static
    {
        return $this->state(fn () => [
            'id_riwayat' => $induk->id_riwayat,
            'id_parent'  => $induk->id_komentar,
            'id_akun'    => $induk->riwayat->id_akun, // pengelola yang menulis riwayat tersebut
            'isi'        => fake()->randomElement([
                'Terima kasih atas laporannya, tim kami sudah mencatat dan sedang menindaklanjuti.',
                'Baik, petugas akan meninjau lokasi tersebut dalam waktu dekat.',
                'Terima kasih informasinya. Perbaikan sudah kami jadwalkan.',
                'Mohon maaf atas ketidaknyamanannya, kami akan memberi pembaruan.',
            ]),
            'created_at' => Carbon::parse($induk->created_at)
                ->addHours(fake()->numberBetween(1, 24))
                ->min(now()),
        ]);
    }
}