<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventario extends Model
{
   
   use HasFactory, SoftDeletes;

    protected $table = 'inventario';
    protected $primaryKey = 'id_maquinas';

    protected $fillable = [
       'codigqr',
        'maquina',
        'nombre',
        'serie',
        'marca',
        'imagen_referencia',
        'id_cliente',
        'id_usuario_elimino',
        'id_usuario_modifico',
        
    ];

   


    /**
     *	Campos de la base de datos(inventario): id_maquinas	codigqr	maquina	nombre	serie	marca	imagen_referencia	id_cliente	deleted_at	id_usuario_elimino	id_usuario_modifico	created_at	updated_at	

     */

    /**
     * Relación: Una máquina pertenece a un cliente.
     */
    public function cliente()
    {
       return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    /**
     * Relación: Inventario con  mantenimientos, una maquina tiene muchos mantenimientos, pero un mantenimiento solo pertenece a una maquina
     */
    public function mantenimiento()
    {
        return $this->hasMany(Mantenimiento::class, 'id_maquinas', 'id_maquinas');
    }

    /**
     * Relación: La máquina fue dada de baja por un usuario.
     */
    public function usuarioElimino()
    {
        return $this->belongsTo(User::class, 'id_usuario_elimino', 'id_usuario');
    }
}
