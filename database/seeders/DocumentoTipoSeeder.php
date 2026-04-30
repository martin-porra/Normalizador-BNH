<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Importante para usar la base de datos

class DocumentoTipoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('documento_tipos')->insert([
            ['id' => 1, 'descripcion' => 'DNI', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'descripcion' => 'DOCUMENTO EXTRANJERO', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'descripcion' => 'NO POSEE', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'descripcion' => 'EN TRAMITE', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
