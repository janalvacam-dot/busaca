<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventario>
 */
class InventarioFactory extends Factory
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
            'codigqr' => $this->faker->uuid(),
            'maquina' => $this->faker->word(),
            'nombre' => $this->faker->word(),
            'serie' => $this->faker->numerify('SERIE-####'),
            'marca' => $this->faker->company(),
            'imagen_referencia' => $this->faker->imageUrl(),
            'id_cliente' => \App\Models\Cliente::factory(), /**para referenciarlo */
            'id_usuario_elimino' => null, 
            'id_usuario_modifico' => null, 
        ];
    }
}
