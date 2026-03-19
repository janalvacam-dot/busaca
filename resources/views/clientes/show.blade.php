@extends('layouts.app')

@section('content')
    <h1>Detalles del Cliente</h1>
    <a href="{{route('clientes.index')}}" class="btn btn-secondary mb-3">Volver al listado de clientes</a>
    <br>
    <label class="fw-bold">ID</label>
    <p>{{$cliente->id_cliente}}</p>
    
    <label class="fw-bold">Razón Social</label>
    <p>{{$cliente->razon_social}}</p>

    <label class="fw-bold">Nombre del Dueño</label>
    <p>{{$cliente->nombre_dueno}}</p>

    <label class="fw-bold">Teléfono</label>
    <p>{{$cliente->telefono}}</p>

     <label class="fw-bold">Dirección</label>
     <br>
      <p>{{$cliente->direccion}}</p>
     <br>
     <label class="fw-bold">Correo</label>
     <br>
     <p>{{$cliente->correo}}</p>
     <br>
     <br>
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