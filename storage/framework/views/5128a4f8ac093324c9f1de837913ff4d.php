<?php $__env->startSection('content'); ?>
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ <?php echo e(auth()->user()->rol ?? 'NO EXISTE LA COLUMNA'); ?> ]
</div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Inventario General</h1>
            <div class="d-flex gap-2">
                <button id="btn-iniciar-camara" class="btn btn-primary">
                    <i class="bi bi-qr-code-scan"></i> Escanear QR
                </button>
                <a href="<?php echo e(route('inventarios.create')); ?>" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-lg"></i> Crear nuevo registro
                </a>
            </div>
        </div>
        <div class="card mb-4 shadow-sm text-center" id="tarjeta-camara" style="display: none;">
            <div class="card-body">
                <div id="lector-camara" style="width: 100%; max-width: 500px; margin: 0 auto;"></div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Serie</th>
                                <th>Código QR</th>
                                <th>Imagen</th>
                                <th>Cliente</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php $__currentLoopData = $inventarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="fw-bold text-primary">#<?php echo e($inventario->id_maquinas); ?></td>
                                <td><?php echo e($inventario->nombre); ?></td>
                                <td><span class="badge bg-secondary"><?php echo e($inventario->serie); ?></span></td>
                                <td>
                                    <div class="my-2">
                                        <?php echo \QrCode::size(80)->generate(route('qr.escanear', $inventario->codigqr)); ?>

                                    </div>
                                </td>
                                <td><?php echo e($inventario->imagen_referencia); ?></td>
                                <td><?php echo e($inventario->cliente->razon_social ?? 'N/A'); ?></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
        
                         <?php
                                $horasPasadas = $inventario->updated_at ? $inventario->updated_at->diffInHours(now()) : 0;
                                 $rol = trim(strtolower(auth()->user()->rol)); 
                         ?>

                               <a href="<?php echo e(route('inventarios.show', $inventario->id_maquinas)); ?>" class="btn btn-sm btn-outline-info" title="Ver">
                                    <i class="bi bi-eye"></i>
                              </a>

                              <?php if($rol === 'administrador' || ($rol === 'técnico' && $horasPasadas <= 1)): ?>
                             <a href="<?php echo e(route('inventarios.edit', $inventario->id_maquinas)); ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                 <i class="bi bi-pencil"></i>
                             </a>
        <?php else: ?>
            <button class="btn btn-sm btn-outline-secondary" disabled title="Tiempo de edición expirado (12h)">
                <i class="bi bi-lock"></i>
            </button>
        <?php endif; ?>

        <form action="<?php echo e(route('inventarios.destroy', $inventario->id_maquinas)); ?>" method="post" onsubmit="return confirm('¿Está seguro de dar de baja este equipo?');">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-sm btn-outline-danger" title="Dar de baja">
                <i class="bi bi-trash"></i>
            </button>
        </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btnIniciar = document.getElementById('btn-iniciar-camara');
        const tarjetaCamara = document.getElementById('tarjeta-camara');
        
        // Creamos el lector
        const html5QrCode = new Html5Qrcode("lector-camara");

        btnIniciar.addEventListener('click', function() {
            // Mostramos el contenedor de la cámara
            tarjetaCamara.style.display = "block";
            btnIniciar.style.display = "none";

            // Prendemos la cámara trasera del celular (environment)
            html5QrCode.start(
                { facingMode: "environment" }, 
                {
                    fps: 10,    // Cuadros por segundo
                    qrbox: { width: 250, height: 250 } // El cuadrito para apuntar
                },
                // ¿Qué pasa si lee un código con éxito?
                function onScanSuccess(textoEscaneado, decodedResult) {
                    // Detenemos la cámara
                    html5QrCode.stop().then((ignore) => {
                        // Como tu QR ya tiene la ruta completa de Laravel, 
                        // simplemente obligamos al navegador a ir a esa dirección
                        window.location.href = textoEscaneado;
                    });
                },
                // Si está escaneando pero no encuentra nada, no hacemos nada
                function onScanFailure(error) {
                    // console.warn(`Code scan error = ${error}`);
                }
            ).catch((err) => {
                alert("Error al abrir la cámara. Revisa los permisos o asegúrate de usar HTTPS. Error: " + err);
                // Reseteamos los botones
                tarjetaCamara.style.display = "none";
                btnIniciar.style.display = "inline-block";
            });
        });
    });
</script>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/inventarios/index.blade.php ENDPATH**/ ?>