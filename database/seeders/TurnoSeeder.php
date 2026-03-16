<?php

// namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class TurnoSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         //
//     }
// }

namespace Database\Seeders;

use App\Models\Turno;
use Illuminate\Database\Seeder;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'ioma_pami'   => 'OPM',
            'obra_social' => 'OBR',
            'particular'  => 'PAR',
            'perfumeria'  => 'PER',
        ];

        foreach ($tipos as $tipo => $prefijo) {
            for ($i = 1; $i <= 3; $i++) {
                Turno::create([
                    'numero' => $prefijo . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'tipo'   => $tipo,
                    'estado' => 'pendiente',
                ]);
            }
        }
    }
}
