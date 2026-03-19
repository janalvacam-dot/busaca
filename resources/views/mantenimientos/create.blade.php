@extends('layouts.app')

@section('content')
    <h1>Hola estoy en create de mantenimiento</h1>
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
    <form action="{{route('mantenimientos.store')}}" method="post" enctype="multipart/form-data">
        
    @csrf
    <select name="id_maquinas" required> <option value="">Seleccione una máquina...</option>
    @foreach($inventarios as $inventario) 
        <option value="{{ $inventario->id_maquinas }}">{{ $inventario->nombre }}</option>
    @endforeach
   </select>
    <select name="id_cliente" required> <option value="">Seleccione un cliente...</option>
     @foreach($clientes as $cliente)
        <option value="{{ $cliente->id_cliente }}">{{ $cliente->razon_social }}</option>
      @endforeach
    </select>
        <input type="date" name="fecha_mantenimiento">
        <h3>Observaciones</h3>
        <input type="text" name="observaciones">
        <textarea name="comentario"></textarea>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
    </form>
@endsection
 <!--
     	Campos de la base de datos(Mantenimientos): 
        id_mantenimiento	
        id_maquinas	id_cliente	
        fecha_mantenimiento	observaciones	
        comentario
        deleted_at
        id_usuario_elimino	
        id_usuario_modifico
        updated_at	
    -->