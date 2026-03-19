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
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id('id_mantenimiento');
            $table->unsignedBigInteger('id_maquinas');
            $table->unsignedBigInteger('id_cliente');
            $table->date('fecha_mantenimiento');
            $table->text('observaciones')->nullable();
            $table->text('comentario')->nullable();
            $table->softDeletes(); // Para manejar eliminaciones suaves
            $table->unsignedBigInteger('id_usuario_elimino')->nullable();
            $table->unsignedBigInteger('id_usuario_modifico')->nullable();
            $table->timestamps();

            
            $table->foreign('id_maquinas')->references('id_maquinas')->on('inventario')->onDelete('cascade');
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes')->onDelete('cascade');
            $table->foreign('id_usuario_elimino')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_usuario_modifico')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }
    /**
     *	Campos de la base de datos(Mantenimientos): id_mantenimiento	id_maquinas	id_cliente	fecha_mantenimiento	observaciones	comentario	deleted_at	id_usuario_elimino	id_usuario_modifico	updated_at	
    */
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
