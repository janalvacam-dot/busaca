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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('razon_social', 100);
            $table->string('nombre_dueno', 100);
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 100)->unique();
            $table->softDeletes(); 
            $table->unsignedBigInteger('id_usuario_elimino')->nullable();
            $table->unsignedBigInteger('id_usuario_modifico')->nullable();
            $table->timestamps();

      
            $table->foreign('id_usuario_elimino')->references('id_usuario')->on('usuarios');
            $table->foreign('id_usuario_modifico')->references('id_usuario')->on('usuarios');
        });
    }
    /**
        *	Campos de la base de datos(clientes): id_cliente	razon_social	nombre_dueno	direccion	telefono	correo	deleted_at	id_usuario_elimino	id_usuario_modifico	created_at	updated_at	
*updated_at	
	
        */
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
