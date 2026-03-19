<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class MantenimientoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'fecha_mantenimiento' => $this->faker->date(),
            'observaciones' => $this->faker->paragraph(),
            'comentario' => $this->faker->paragraph(),
            'id_usuario_elimino' => null, 
            'id_usuario_modifico' => null, 
            'id_maquinas' => \App\Models\Inventario::factory(), 
            'id_cliente' => \App\Models\Cliente::factory(),      

        ];
    }
}
