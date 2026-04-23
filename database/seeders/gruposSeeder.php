<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Grupo;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
    $data = [];

    foreach (range(1, 11) as $grado) {
        foreach (range('A', 'E') as $letra) {
            $data[] = [
                'grado' => $grado,
                'letra' => $letra,
                'carrera_id' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }
    Grupo::insert($data);
    }
}
