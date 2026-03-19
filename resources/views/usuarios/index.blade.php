@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f7f4f4; min-height: 100vh;">
    <div class="mb-4 text-white">
        <h2 class="fw-bold mb-0">GESTIÓN DE USUARIOS</h2>
        <p class="text-secondary small">Administración de accesos y nuevos usuarios.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card bg-dark text-white border-secondary shadow-lg rounded-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">Registrar Usuario</h5>
                    
                    <form action="{{ route('usuarios.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control bg-secondary text-white border-0" placeholder="Ej. Juan Pérez" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Usuario del sistema</label>
                            <input type="text" name="usuario" class="form-control bg-secondary text-white border-0" placeholder="Ej. jperez99" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control bg-secondary text-white border-0" placeholder="correo@ejemplo.com" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Teléfono</label>
                            <input type="text" name="telefono" class="form-control bg-secondary text-white border-0" placeholder="Ej. 5512345678">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Contraseña</label>
                            <input type="password" name="contrasena" class="form-control bg-secondary text-white border-0" placeholder="••••••••" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Rol de Usuario</label>
                            <select name="rol" class="form-select bg-secondary text-white border-0" required>
                                <option value="tecnico">Técnico</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="background-color: #2563eb; border: none;">
                            CREAR CUENTA
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card bg-dark text-white border-secondary shadow-lg rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="text-secondary" style="font-size: 0.85rem;">
                                <tr>
                                    <th class="ps-4 py-3 border-bottom border-secondary">USUARIO</th>
                                    <th class="py-3 border-bottom border-secondary">TELÉFONO</th>
                                    <th class="py-3 border-bottom border-secondary">ROL</th>
                                    <th class="text-center pe-4 py-3 border-bottom border-secondary">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuarios as $user)
                                <tr>
                                    <td class="ps-4 py-3 border-bottom border-secondary">
                                        <div class="fw-bold">{{ $user->nombre }}</div>
                                        <div class="text-info small">{{ $user->correo }}</div>
                                    </td>
                                    <td class="py-3 border-bottom border-secondary text-light">
                                        {{ $user->telefono ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 border-bottom border-secondary">
                                        @if(strtolower($user->rol) === 'administrador')
                                            <span class="badge bg-primary px-3 py-2 rounded-pill">ADMIN</span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2 rounded-pill">TÉCNICO</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4 py-3 border-bottom border-secondary">
                                        @if(auth()->user()->id_usuario !== $user->id_usuario)
                                            <form action="{{ route('usuarios.destroy', $user->id_usuario) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-light" title="Eliminar">
                                                    <i class="bi bi-trash fs-5"></i>
                                                </button>
                                            </form>

                                        @else
                                            <span class="text-muted small fst-italic">TU SESIÓN</span>
                                        @endif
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
</div>
@endsection