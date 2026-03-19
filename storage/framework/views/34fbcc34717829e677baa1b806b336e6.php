<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detalles del Mantenimiento: <?php echo e($mantenimientos->inventario->nombre ?? 'N/A'); ?></h5>
            <a href="<?php echo e(route('mantenimientos.index')); ?>" class="btn btn-sm btn-light">Volver</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <div class="bg-light rounded p-4 border">
                        <i class="bi bi-tools" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-2">Mantenimiento Registrado</p>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table table-sm">
                        <tr><th>ID de Mantenimiento:</th><td><?php echo e($mantenimientos->id_mantenimiento); ?></td></tr>
                        <tr><th>Maquina:</th><td><?php echo e($mantenimientos->inventario->nombre ?? 'N/A'); ?></td></tr>
                        <tr><th>Cliente:</th><td><?php echo e($mantenimientos->cliente->razon_social ?? 'N/A'); ?></td></tr>
                        <tr><th>Observaciones:</th><td><span class="text-break"><?php echo e($mantenimientos->observaciones); ?></span></td></tr>
                        <tr><th>Comentario:</th><td><?php echo e($mantenimientos->comentario); ?></td></tr>
                        <tr><th>Fecha Mantenimiento:</th><td><?php echo e($mantenimientos->fecha_mantenimiento); ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?php echo e(route('mantenimientos.index')); ?>" class="btn btn-secondary">Generar reporte PDF (Próximamente)</a>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/mantenimientos/show.blade.php ENDPATH**/ ?>