<?php $__env->startSection('content'); ?>
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ <?php echo e(auth()->user()->rol ?? 'NO EXISTE LA COLUMNA'); ?> ]
</div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Mantenimientos</h1>
            
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('mantenimientos.create')); ?>" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-lg"></i> Crear nuevo registro
                </a>
                
                <?php if(trim(strtolower(auth()->user()->rol)) === 'administrador'): ?>
                 <a href="<?php echo e(route('mantenimientos.historial')); ?>" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-clock-history"></i> Historial de Bajas
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Maquina</th>
                                <th>Cliente</th>
                                <th>Observaciones</th>
                                <th>Comentario</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $mantenimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mantenimiento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="fw-bold text-primary">#<?php echo e($mantenimiento->id_mantenimiento); ?></td>
                                <td><span class="badge bg-secondary"><?php echo e($mantenimiento->inventario->nombre ?? 'N/A'); ?></span></td>
                                <td><span class="badge bg-secondary"><?php echo e($mantenimiento->cliente->razon_social ?? 'N/A'); ?></span></td>
                                <td><?php echo e($mantenimiento->observaciones); ?></td>
                                <td><?php echo e($mantenimiento->comentario); ?></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        
                                        <a href="<?php echo e(route('mantenimientos.show', $mantenimiento->id_mantenimiento)); ?>" class="btn btn-sm btn-outline-info" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                         <a href="<?php echo e(route('mantenimientos.edit', $mantenimiento->id_mantenimiento)); ?>" class="btn btn-sm btn-outline-info" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                            <form action="<?php echo e(route('mantenimientos.destroy', $mantenimiento->id_mantenimiento)); ?>" method="post" onsubmit="return confirm('¿Está seguro de dar de baja este equipo?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Dar de baja">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/mantenimientos/index.blade.php ENDPATH**/ ?>