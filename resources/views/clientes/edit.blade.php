@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ {{ auth()->user()->rol ?? 'NO EXISTE LA COLUMNA' }} ]
</div>
     <h1>Hola estoy en edit de clientes</h1>
      <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver al Inventario Activo</a>
     <br>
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
    <form action="{{route('clientes.update', $cliente->id_cliente)}}" method="post">
        @csrf
        @method('PUT')
        <br>
     <div class="mb-3">
    <label class="form-label fw-bold">Razón Social </label>
    <input type="text" name="razon_social" class="form-control" value="{{ $cliente->razon_social }}">
    </div>

   <div class="mb-3">
         <label class="form-label fw-bold">Nombre del Dueño</label>
         <input type="text" name="nombre_dueno" class="form-control" value="{{ $cliente->nombre_dueno }}">
     </div>
    <div class="mb-3">
         <label class="form-label fw-bold">Dirección</label>
         <input type="text" name="direccion" class="form-control" value="{{ $cliente->direccion }}">
     </div>
   <div class="mb-3">
         <label class="form-label fw-bold">Teléfono (obligatorio)</label>
         <input type="text" name="telefono" class="form-control" value="{{ $cliente->telefono }}" placeholder="Ej. 5512345678" required>
   </div>
   <div class="mb-3">
          <label class="form-label fw-bold">Correo (opcional)</label>
         <input type="email" name="correo" class="form-control" value="{{ $cliente->correo }}" placeholder="Ej. juan@empresa.com">
  </div>
      <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>
@endsection
<!--
     	Campos de la base de datos(CLIENTES):   
    

     id_cliente
    nombre
    direccion
    correo
    deleted_at
    id_usuario_elimino
    id_usuario_modifico
    created_at
    updated_at

    -->