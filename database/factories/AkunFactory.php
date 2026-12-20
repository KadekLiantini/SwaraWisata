<?php

namespace Database\Factories;

use App\Models\Akun;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AkunFactory extends Factory
{
    protected $model = Akun::class;

    public function definition(): array
    {
        return [
            'username' => Str::slug(fake()->unique()->name(), '_'),
            // Cast password di model Akun otomatis meng-hash nilai ini, jadi tidak perlu Hash::make()
            'password'       => 'password',
            'role'           => Akun::ROLE_WISATAWAN,
            'id_destinasi'   => null,
            'remember_token' => Str::random(10),
            'created_at'     => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}