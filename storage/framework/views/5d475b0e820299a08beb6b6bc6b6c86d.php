

<?php $__env->startSection('content'); ?>
    <h1>Historial de Clientes (Clientes Eliminados)</h1>
    
    <a href="<?php echo e(route('clientes.index')); ?>" class="btn btn-secondary">Volver a Clientes Activo</a>
    <br><br>

    <table style="border-collapse: collapse; width: 100%;" border="1">
        <tr style="background-color: #ffe6e6; ">
            <th style="padding: 8px; text-align: left;">ID</th>   
            <th style="padding: 8px; text-align: left;">Nombre</th>
            <th style="padding: 8px; text-align: left;">correo</th>
            <th style="padding: 8px; text-align: left;">Fecha de Baja</th>
            <th style="padding: 8px; text-align: left;">Usuario que eliminó</th>
            <th style="padding: 8px; text-align: left;">Estado</th>
        </tr>
        <?php $__empty_1 = true; $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="padding: 8px; text-align: left;"><?php echo e($cliente->id_cliente); ?></td>
            <td style="padding: 8px; text-align: left;"><?php echo e($cliente->nombre); ?></td>
            <td style="padding: 8px; text-align: left;"><?php echo e($cliente->correo); ?></td>    
            <td style="padding: 8px; text-align: left;"><?php echo e($cliente->deleted_at); ?></td>
            <td style="padding: 8px; text-align: left;"><?php echo e($cliente->usuarioElimino->nombre ?? 'Desconocido'); ?></td>
            <td style="padding: 8px; text-align: center; color: red; font-weight: bold;">DE BAJA</td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="7" style="padding: 8px; text-align: center;">No hay registros en el historial de bajas.</td>
        </tr>
        <?php endif; ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/clientes/historial.blade.php ENDPATH**/ ?>