<?php $__env->startSection('content'); ?>
    <h1>Historial de Bajas (Mantenimientos Eliminados)</h1>
    
    <a href="<?php echo e(route('mantenimientos.index')); ?>" class="btn btn-secondary">Volver al Mantenimiento Activo</a>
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
        <?php $__empty_1 = true; $__currentLoopData = $mantenimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mantenimiento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($mantenimiento->id_mantenimiento); ?></td>
            <td><?php echo e($mantenimiento->inventario->nombre ?? 'N/A'); ?></td>
            <td><?php echo e($mantenimiento->cliente->nombre ?? 'N/A'); ?></td>
            <td><?php echo e($mantenimiento->observaciones); ?></td>
            <td><?php echo e($mantenimiento->comentario); ?></td>
            <td><?php echo e($mantenimiento->usuarioElimino->nombre ?? 'Desconocido'); ?></td>
            <td class="text-danger fw-bold">DE BAJA</td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="7" style="padding: 8px; text-align: center;">No hay registros en el historial de bajas.</td>
        </tr>
        <?php endif; ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/mantenimientos/historial.blade.php ENDPATH**/ ?>