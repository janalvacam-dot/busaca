

<?php $__env->startSection('content'); ?>
    <h1>Historial de Bajas (Máquinas Eliminadas)</h1>
    
    <a href="<?php echo e(route('inventarios.index')); ?>" class="btn btn-secondary">Volver al Inventario Activo</a>
    <br><br>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-danger">
            <tr>
                <th>ID</th>   
                <th>Nombre</th>
                <th>Serie</th>
                <th>Cliente</th>
                <th>Fecha de Baja</th>
                <th>Usuario que eliminó</th>
                <th>Estado</th>
            </tr>
        </thead>
        <?php $__empty_1 = true; $__currentLoopData = $inventarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($inventario->id_maquinas); ?></td>
            <td><?php echo e($inventario->nombre); ?></td>
            <td><?php echo e($inventario->serie); ?></td>    
            <td><?php echo e($inventario->cliente->nombre ?? 'N/A'); ?></td>
            <td><?php echo e($inventario->deleted_at); ?></td>
            <td><?php echo e($inventario->usuarioElimino->nombre ?? 'Desconocido'); ?></td>
            <td class="text-danger fw-bold">DE BAJA</td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="7" style="padding: 8px; text-align: center;">No hay registros en el historial de bajas.</td>
        </tr>
        <?php endif; ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/inventarios/historial.blade.php ENDPATH**/ ?>