@extends('layouts.app') 

@section('content')

<div class="container-fluid p-4">
    <h1 class="h3 mb-4 text-gray-800 font-bold">Panel de Control</h1>

    <div class="row g-4 mb-5">
        
        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm border-0 rounded-4" style="border-left: 6px solid black !important; background-color: #f8f9fa;">
                <div class="card-body p-4">
                    <p class="fs-1 fw-bolder fst-italic text-dark mb-1 lh-1">{{ count($inventarios) }}</p>
                    <p class="text-muted fw-bold mb-0">Maquinas registradas</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm border-0 rounded-4" style="border-left: 6px solid #0F2041 !important; background-color: #f8f9fa;">
                <div class="card-body p-4">
                    <p class="fs-1 fw-bolder fst-italic mb-1 lh-1" style="color: #0F2041;">{{ count($mantenimientos) ?? 0 }}</p>
                    <p class="text-muted fw-bold mb-0">Mantenimientos registrados</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm border-0 rounded-4" style="border-left: 6px solid #D3B99F !important; background-color: #f8f9fa;">
                <div class="card-body p-4">
                    <p class="fs-1 fw-bolder fst-italic mb-1 lh-1" style="color: #D3B99F;">{{ count($clientes) }}</p>
                    <p class="text-muted fw-bold mb-0">Clientes registrados</p>
                </div>
            </div>
        </div>

    </div>

    <h2 class="h4 mt-5 mb-4 font-bold italic text-gray-600">Últimos movimientos</h2>

    {{-- 📋 Tabla Inventario --}}
    <h3 class="h5 mb-3 text-gray-700">Inventario</h3>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light text-center">
                        <tr>
                            <th class="border border-gray-300">ID</th>
                            <th class="border border-gray-300">Máquina</th>
                            <th class="border border-gray-300">Serie</th>
                            <th class="border border-gray-300">Marca</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventarios->sortByDesc('id')->take(3) as $inventario)
                        <tr class="text-center">
                            <td class="fw-bold text-primary">#{{ $inventario->id_maquinas }}</td>
                            <td>{{ $inventario->maquina }}</td>
                            <td><span class="badge bg-secondary">{{ $inventario->serie }}</span></td>
                            <td class="text-muted small">{{ $inventario->codigqr }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">No hay máquinas registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 🔧 Tabla Mantenimientos --}}
    <h3 class="h5 mt-4 mb-3 text-gray-700">Mantenimientos</h3>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light text-center">
                        <tr>
                            <th class="border border-gray-300">ID</th>
                            <th class="border border-gray-300">Máquina</th>
                            <th class="border border-gray-300">Observaciones</th>
                            <th class="border border-gray-300">Comentario</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mantenimientos->sortByDesc('id')->take(3) as $mantenimiento)
                        <tr class="text-center">
                            <td class="fw-bold text-primary">#{{ $mantenimiento->id_mantenimiento }}</td>
                            <td>{{ $mantenimiento->maquina->nombre ?? 'N/A' }}</td>
                            <td><span class="badge bg-secondary text-wrap">{{ $mantenimiento->observaciones }}</span></td>
                            <td class="text-muted small">{{ $mantenimiento->comentario }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">No hay mantenimientos registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection