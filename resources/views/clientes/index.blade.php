@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ {{ auth()->user()->rol ?? 'NO EXISTE LA COLUMNA' }} ]
</div>
     <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Inventario General</h1>
            
            <div class="d-flex gap-2">
                <a href="{{ route('clientes.create') }}" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-lg"></i> Crear nuevo registro
                </a>
              
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
             <tr>
               <th>ID</th>
               <th>Razón Social</th>
               <th>Nombre del Dueño</th>  
               <th>Dirección</th>        
               <th>Teléfono</th>  
               <th>Correo</th>
               <th class="text-center">Acciones</th>           
             </tr>
                        </thead>
                        <tbody>
         @foreach($clientes as $cliente)
        <tr>
             <td class="fw-bold text-primary">#{{$cliente->id_cliente}}</td>
             <td>{{$cliente->razon_social}}</td>
             <td>{{$cliente->nombre_dueno}}</td>
             <td>{{$cliente->direccion}}</td>
             <td>{{$cliente->telefono}}</td>
             <td>{{$cliente->correo}}</td>
             <td>
                 <div class="d-flex justify-content-center gap-2">
                     <a href="{{route('clientes.show', $cliente->id_cliente)}}" class="btn btn-sm btn-outline-info" title="Ver"><i class="bi bi-eye"></i></a>
                     @if(trim(strtolower(auth()->user()->rol)) === 'administrador')
                     <a href="{{route('clientes.edit', $cliente->id_cliente)}}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                    @endif
                     <form action="{{route('clientes.destroy', $cliente->id_cliente)}}" method="post" onsubmit="return confirm('¿Eliminar cliente?');">
                        @csrf
                        @method('DELETE')
                       <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                    </form> 
                </div>
             </td>
        </tr>
        @endforeach
                        </tbody>
                      </table>
                 </div>
                </div>
            </div>
        </div>
    </div>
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