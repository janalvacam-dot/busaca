@extends('layouts.app')

@section('content')
    <h1>Hola estoy en editar de inventario</h1>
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
    <form action="{{ route('inventarios.update', $inventario->id_maquinas) }}" method="post" enctype="multipart/form-data">
         @csrf
         @method('PUT')
         <h3>Ingresa el codigo qr</h3>
         <input type="text" name="codigqr" placeholder="Código QR del inventario" value="{{ old('codigqr', $inventario->codigqr) }}">
         <br>
         <h3>Maquina</h3>
         <input type="text" name="maquina" placeholder="Maquina" value="{{ old('maquina', $inventario->maquina) }}">
         <br>
            <h3>Nombre</h3>
         <input type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre', $inventario->nombre) }}">
         <br>
         <h3>Serie</h3>
         <input type="text" name="serie" placeholder="serie" value="{{ old('serie', $inventario->serie) }}">
         <br>
         <h3>Marca</h3>
         <input type="text" name="marca" placeholder="Marca" value="{{ old('marca', $inventario->marca) }}">
         <br>
         <h3>Imagen de referencia para el inventario</h3>
         <label for="imagen_referencia">Seleccionar imagen:</label>
         <input type="file" name="imagen_referencia" id="imagen_referencia" accept="image/*">
         <br>
        <h3>Cliente</h3>
      
        <select name="id_cliente"> <option value="">Seleccione un cliente...</option>
             @foreach($clientes as $cliente)
             <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente', $inventario->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>{{ $cliente->razon_social }}</option>
            @endforeach
        </select>
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
    </form>
@endsection
<!--
     	Campos de la base de datos(Inventario):   
    id_maquinas
    codigqr
    maquina
    nombre
    serie
    marca
    imagen_referencia
    id_cliente
    deleted_at
    id_usuario_elimino
    id_usuario_modifico
    created_at
    updated_at	
    -->