<?php $__env->startSection('content'); ?>
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ <?php echo e(auth()->user()->rol ?? 'NO EXISTE LA COLUMNA'); ?> ]
</div>
     <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Inventario General</h1>
            
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('clientes.create')); ?>" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-lg"></i> Crear nuevo registro
                </a>
              
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
             <tr>
               <th>ID</th>
               <th>Razón Social</th>
               <th>Nombre del Dueño</th>  
               <th>Dirección</th>        
               <th>Teléfono</th>  
               <th>Correo</th>
               <th class="text-center">Acciones</th>           
             </tr>
                        </thead>
                        <tbody>
         <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
             <td class="fw-bold text-primary">#<?php echo e($cliente->id_cliente); ?></td>
             <td><?php echo e($cliente->razon_social); ?></td>
             <td><?php echo e($cliente->nombre_dueno); ?></td>
             <td><?php echo e($cliente->direccion); ?></td>
             <td><?php echo e($cliente->telefono); ?></td>
             <td><?php echo e($cliente->correo); ?></td>
             <td>
                 <div class="d-flex justify-content-center gap-2">
                     <a href="<?php echo e(route('clientes.show', $cliente->id_cliente)); ?>" class="btn btn-sm btn-outline-info" title="Ver"><i class="bi bi-eye"></i></a>
                     <?php if(trim(strtolower(auth()->user()->rol)) === 'administrador'): ?>
                     <a href="<?php echo e(route('clientes.edit', $cliente->id_cliente)); ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                    <?php endif; ?>
                     <form action="<?php echo e(route('clientes.destroy', $cliente->id_cliente)); ?>" method="post" onsubmit="return confirm('¿Eliminar cliente?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                       <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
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
    </div>
<?php $__env->stopSection(); ?>
<!--
     	Campos de la base de datos(CLIENTES):   
    

     id_cliente
    nombre
    direccion
    correo
    deleted_at
    id_usuario_elimino
    id_usuario_modifico
    created_at
    updated_at

    -->
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/clientes/index.blade.php ENDPATH**/ ?>