
<div class="row justify-content-center mt-5">
    <div class="col-md-5 mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            
            <div class="card-header bg-dark text-white text-center py-4 rounded-top-4">
                <h2 class="mb-0 fw-bold">Difer Trade</h2>
                <p class="mb-0 text-white-50">Acceso Seguro al Sistema</p>
            </div>

            <div class="card-body p-5 bg-white rounded-bottom-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-0 border-start border-danger border-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    <div class="form-floating mb-4">
                        <input type="email" class="form-control shadow-sm" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                        <label for="email text-muted">Correo Electrónico</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control shadow-sm" id="password" name="password" placeholder="Contraseña" required>
                        <label for="password text-muted">Contraseña</label>
                    </div>
                    
                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-primary btn-lg fw-bold shadow-sm" type="submit">
                            Iniciar Sesión <i class="bi bi-box-arrow-in-right ms-2"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
