<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateOperatorDummy extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('id_ID');

        foreach (range(1, 100) as $index) {
            DB::table('operator')->insert([
                'nama_operator'     => $faker->name,
                'email'             => $faker->unique()->safeEmail,
                'no_telepon'        => $faker->numerify('08##########'),
                'spesialisasi'      => $faker->randomElement(['Sound System', 'Videotron', 'Lighting', 'Semua']),
                'tanggal_bergabung' => $faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
                'status'            => $faker->randomElement(['aktif', 'aktif', 'aktif', 'nonaktif']),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
