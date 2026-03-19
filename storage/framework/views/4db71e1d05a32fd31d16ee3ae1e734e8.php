<aside class="d-flex flex-column p-3 text-white bg-dark shadow" style="width: 280px; min-height: 100vh;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none px-2">
        <img src="<?php echo e(asset('imagenes/logo.png')); ?>" alt="Logo" class="me-2" style="width: 60px; height: 60px;">
        <span class="fs-4 fw-bold">Difer Trade</span></a>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
          <li class="nav-item">
            <a href="<?php echo e(route('Inicio.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('Inicio.*') ? 'active' : ''); ?>">
                <i class="bi bi-house me-2"></i> Inicio
            </a>
        </li>
         <li>
            <a href="<?php echo e(route('clientes.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('clientes.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-badge me-2"></i> Clientes
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('inventarios.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('inventarios.*') ? 'active' : ''); ?>">
                <i class="bi bi-box2 me-2"></i> Inventario
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('mantenimientos.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('mantenimientos.*') ? 'active' : ''); ?>">
                <i class="bi bi-tools me-2"></i> Mantenimientos
            </a>
        </li>
        <?php if(auth()->user()->rol === 'administrador'): ?>
            <hr>
            <li class="nav-item">
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('usuarios.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people me-2"></i> Usuarios
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <hr>
    <div class="mb-4 px-3 dropup"> 
        <div class="d-flex align-items-center rounded p-2 dropdown-toggle" 
             style="cursor: pointer; transition: background 0.2s;" 
             onmouseover="this.style.backgroundColor='#2a2d35'" 
             onmouseout="this.style.backgroundColor='transparent'"
             data-bs-toggle="dropdown" aria-expanded="false" id="perfilDropdown">
            
            <div class="d-flex justify-content-center align-items-center rounded" style="width: 35px; height: 35px; background-color: #5c5c5c; color: white; font-weight: bold; flex-shrink: 0; font-size: 14px;">
                <?php echo e(strtoupper(substr(auth()->user()->name ?? 'US', 0, 2))); ?>

            </div>

            <div class="text-truncate ms-3 fw-bold" style="color: #e0e0e0; font-size: 14px; flex-grow: 1; max-width: 130px;">
               <?php echo e(auth()->user()->rol ?? 'NO EXISTE'); ?>

            </div>
            
        </div>
        <ul class="dropdown-menu dropdown-menu-dark shadow mb-2" aria-labelledby="perfilDropdown" style="width: 90%; min-width: 200px; border-radius: 10px;">
            
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?php echo e(route('perfiles.index')); ?>">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Mi Perfil
                </a>
            </li>
            
            <li><hr class="dropdown-divider border-gray-600"></li>
            
            <li>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0 p-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 fw-bold hover-bg-danger">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </li>
        </ul>

    </div>
</aside>
<?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/components/sidebar.blade.php ENDPATH**/ ?>