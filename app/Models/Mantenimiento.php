<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mantenimiento extends Model
{
    //
    
   use HasFactory, SoftDeletes;

    protected $table = 'mantenimientos';
    protected $primaryKey = 'id_mantenimiento';

    protected $fillable = [
        'id_maquinas',
        'id_cliente',
        'fecha_mantenimiento',
        'observaciones',
        'comentario',
        'id_usuario_elimino',
        'id_usuario_modifico',
    ];
    /**
 *	Campos de la base de datos(mantenimientos):id_mantenimiento	id_maquinas	id_cliente	fecha_mantenimiento	observaciones	comentario	deleted_at	id_usuario_elimino	id_usuario_modifico	created_at	updated_at	

 */
        /**
        * Relación: Un mantenimiento pertenece a una máquina.
        */
        public function inventario()
        {
            return $this->belongsTo(Inventario::class, 'id_maquinas', 'id_maquinas');
        }
    
        /**
        * Relación: Un mantenimiento pertenece a un cliente.
        */
        public function cliente()
        {
            return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
        }
public function maquina()
{
    return $this->belongsTo(Inventario::class, 'id_maquinas');
}
}
