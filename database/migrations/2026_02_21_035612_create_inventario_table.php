<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventario', function (Blueprint $table) {
            $table->id('id_maquinas');
            $table->string('codigqr', 100)->unique();
            $table->string('maquina', 100);
            $table->string('nombre', 100);
            $table->string('serie', 50)->nullable();
            $table->string('marca', 100)->nullable();
            $table->string('imagen_referencia', 255)->nullable();
            $table->unsignedBigInteger('id_cliente');
            $table->softDeletes(); // Para manejar eliminaciones suaves
            $table->unsignedBigInteger('id_usuario_elimino')->nullable();
            $table->unsignedBigInteger('id_usuario_modifico')->nullable();
            $table->timestamps();

            
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
            $table->foreign('id_usuario_elimino')->references('id_usuario')->on('usuarios');
            $table->foreign('id_usuario_modifico')->references('id_usuario')->on('usuarios');
        });
    }

    /**
     *	Campos de la base de datos (Inventario): id_maquinascodigqr	maquina	nombre	serie	marca	imagen_referencia	id_cliente	deleted_at	id_usuario_elimino	id_usuario_modifico	updated_at	
     */
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario');
    }
};
