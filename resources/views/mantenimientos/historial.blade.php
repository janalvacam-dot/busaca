@extends('layouts.app')

@section('content')
    <h1>Historial de Bajas (Mantenimientos Eliminados)</h1>
    
    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Volver al Mantenimiento Activo</a>
    <br><br>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-danger">
            <tr>
                <th>ID</th>   
                <th>Maquina</th>
                <th>Cliente</th>
                <th>Observaciones</th>
                <th>Comentario</th>
                <th>Usuario que eliminó</th>
                <th>Estado</th>
            </tr>
        </thead>
        @forelse($mantenimientos as $mantenimiento)
        <tr>
            <td>{{ $mantenimiento->id_mantenimiento }}</td>
            <td>{{ $mantenimiento->inventario->nombre ?? 'N/A' }}</td>
            <td>{{ $mantenimiento->cliente->nombre ?? 'N/A' }}</td>
            <td>{{ $mantenimiento->observaciones }}</td>
            <td>{{ $mantenimiento->comentario }}</td>
            <td>{{ $mantenimiento->usuarioElimino->nombre ?? 'Desconocido' }}</td>
            <td class="text-danger fw-bold">DE BAJA</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="padding: 8px; text-align: center;">No hay registros en el historial de bajas.</td>
        </tr>
        @endforelse
    </table>
@endsection