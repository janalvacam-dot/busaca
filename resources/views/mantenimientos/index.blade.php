@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ {{ auth()->user()->rol ?? 'NO EXISTE LA COLUMNA' }} ]
</div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Mantenimientos</h1>
            
            <div class="d-flex gap-2">
                <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-lg"></i> Crear nuevo registro
                </a>
                
                @if(trim(strtolower(auth()->user()->rol)) === 'administrador')
                 <a href="{{ route('mantenimientos.historial') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-clock-history"></i> Historial de Bajas
                </a>
                @endif
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Maquina</th>
                                <th>Cliente</th>
                                <th>Observaciones</th>
                                <th>Comentario</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mantenimientos as $mantenimiento)
                            <tr>
                                <td class="fw-bold text-primary">#{{ $mantenimiento->id_mantenimiento }}</td>
                                <td><span class="badge bg-secondary">{{ $mantenimiento->inventario->nombre ?? 'N/A'}}</span></td>
                                <td><span class="badge bg-secondary">{{ $mantenimiento->cliente->razon_social ?? 'N/A'}}</span></td>
                                <td>{{ $mantenimiento->observaciones }}</td>
                                <td>{{ $mantenimiento->comentario }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        
                                        <a href="{{ route('mantenimientos.show', $mantenimiento->id_mantenimiento) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                         <a href="{{ route('mantenimientos.edit', $mantenimiento->id_mantenimiento) }}" class="btn btn-sm btn-outline-info" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                            <form action="{{ route('mantenimientos.destroy', $mantenimiento->id_mantenimiento) }}" method="post" onsubmit="return confirm('¿Está seguro de dar de baja este equipo?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Dar de baja">
                                                    <i class="bi bi-trash"></i>
                                                </button>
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
@endsection