@extends('layouts.app')

@section('content')
    <h1>Hola estoy en editar de Mantenimiento</h1>
    @if ($errors->any())
        <div style="color: red;">
            <strong>Opps!</strong> 
            Hay algunos problemas con los datos ingresados.
            <br><br>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('mantenimientos.update', $mantenimientos->id_mantenimiento) }}" method="post" enctype="multipart/form-data">
         @csrf
         @method('PUT')
        <select name="id_maquinas"> <option value="">Seleccione una máquina...</option>
             @foreach($inventarios as $inventario)
             <option value="{{ $inventario->id_maquinas }}" {{ old('id_maquinas', $mantenimientos->id_maquinas) == $inventario->id_maquinas ? 'selected' : '' }}>{{ $inventario->maquina }}</option>
            @endforeach
        </select>
        <select name="id_cliente"> <option value="">Seleccione un cliente...</option>
             @foreach($clientes as $cliente)
             <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente', $mantenimientos->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>{{ $cliente->razon_social }}</option>
            @endforeach
        </select>
         <br>
         <h3>Cambiar fecha de mantenimiento</h3>
         <input type="date" name="fecha_mantenimiento" placeholder="Fecha de mantenimiento" value="{{ old('fecha_mantenimiento', $mantenimientos->fecha_mantenimiento) }}">
         <br>
            <h3>Observaciones</h3>
         <input type="text" name="observaciones" placeholder="Observaciones" value="{{ old('observaciones', $mantenimientos->observaciones) }}">
         <br>
            <h3>Comentario</h3>
         <input type="text" name="comentario" placeholder="Comentario" value="{{ old('comentario', $mantenimientos->comentario) }}">
         <br>
      
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
    </form>
@endsection

<!--
     	Campos de la base de datos(Mantenimiento):   
 
*id_mantenimiento
*id_maquinas
*id_cliente
*fecha_mantenimiento
*observaciones
*comentario
*deleted_at
*id_usuario_elimino
*id_usuario_modifico
*created_at
*updated_at
 
    -->
