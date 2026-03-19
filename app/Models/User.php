<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $table = 'usuarios';

   
    protected $primaryKey = 'id_usuario';

    
    protected $fillable = [
        'nombre',
        'usuario',
        'correo',
        'contrasena',
        'telefono',
        'rol',
        'foto_perfil',
        'firma_imagen', 
    ];

    
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

   
    // Le dice a Laravel cómo se llama tu columna en la base de datos
    public function getAuthPasswordName()
    {
        return 'contrasena';
    }

    // Le entrega a Laravel la contraseña encriptada para que la compare
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    
    protected function casts(): array
    {
        return [

            'contrasena' => 'hashed', 
        ];
    }
}