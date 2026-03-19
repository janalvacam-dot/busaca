<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Importación de los modelos necesarios para poblar la base de datos con datos de prueba.
 */
use App\Models\Cliente; 
use App\Models\Inventario;
use App\Models\Mantenimiento; 

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Se manda a llamar al seeder 
         */
        $this->call([
            UsuarioSeeder::class,
        ]);

        /**
         * Relleno de datos de prueba para Clientes, Inventarios y Mantenimientos.
         */
        Cliente::factory(10)->create(); 
        Inventario::factory(30)->create(); 
        Mantenimiento::factory(50)->create(); 
    }
}