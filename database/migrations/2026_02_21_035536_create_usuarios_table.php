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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 100);
            $table->string('usuario', 50)->unique();
            $table->string('correo', 100)->unique();
            $table->string('contrasena', 255);
            $table->string('telefono', 20)->nullable();
            $table->string('foto_perfil', 255)->nullable();
            $table->string('firma_imagen', 255)->nullable();
            $table->enum('rol', ['administrador', 'usuario'])->default('usuario');
            $table->softDeletes(); 
            $table->timestamps();
        });
    }
    /**
     *	Campos de la base de datos(Usuarios): id_usuario	nombre	usuario	correo	contrasena	telefono	foto_perfil	firma_imagen	rol	deleted_at	updated_at	
     */

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
