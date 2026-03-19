<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'razon_social',
        'nombre_dueno',
        'telefono',
        'direccion',
        'correo',
        'id_usuario_elimino',
        'id_usuario_modifico',
    ];

    /**
     * Campos de la base de datos(clientes): id_cliente, razon_social, nombre_dueno, direccion, telefono, correo, deleted_at, id_usuario_elimino, id_usuario_modifico, created_at, updated_at
     */

    /**
     * Relación: Un cliente tiene muchas máquinas en inventario.
     */
    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'id_cliente', 'id_cliente');
    }
    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_cliente', 'id_cliente');
    }

    /**
     * Relaciones de auditoría: Saber qué usuario modificó o eliminó este cliente.
     */
    public function usuarioModifico()
    {
        return $this->belongsTo(User::class, 'id_usuario_modifico', 'id_usuario');
    }

    public function usuarioElimino()
    {
        return $this->belongsTo(User::class, 'id_usuario_elimino', 'id_usuario');
    }
}
