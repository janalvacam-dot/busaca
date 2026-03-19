<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario; 
use Illuminate\Support\Facades\Hash; 

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Tu cuenta maestra para entrar al sistema
        Usuario::create([
            'nombre' => 'Johan Admin',
            'usuario' => 'JANREx',
            'correo' => 'jackalvcam@gmail.com',
            'contrasena' => Hash::make('12345678'), //Usar Hash para la contraseña
            'telefono' => '2471234567',
            'rol' => 'administrador',
        ]);
    }
}

