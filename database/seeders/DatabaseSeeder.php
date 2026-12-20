<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;    
use Illuminate\Support\Facades\Storage; 

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Salin foto contoh laporan ke storage/app/public/laporan
        if (File::isDirectory(database_path('seeders/foto/laporan'))) {
            foreach (File::files(database_path('seeders/foto/laporan')) as $foto) {
                Storage::disk('public')->put('laporan/'.$foto->getFilename(), File::get($foto->getPathname()));
            }
        }

        $this->call([
            WilayahSeeder::class,
            KategoriSeeder::class,
            DestinasiSeeder::class,
            AkunSeeder::class,
            LaporanDemoSeeder::class,
            DataDummySeeder::class,
        ]);
    }
}