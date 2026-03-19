<?php $__env->startSection('content'); ?>
    <h1>Detalles del Cliente</h1>
    <a href="<?php echo e(route('clientes.index')); ?>" class="btn btn-secondary mb-3">Volver al listado de clientes</a>
    <br>
    <label class="fw-bold">ID</label>
    <p><?php echo e($cliente->id_cliente); ?></p>
    
    <label class="fw-bold">Razón Social</label>
    <p><?php echo e($cliente->razon_social); ?></p>

    <label class="fw-bold">Nombre del Dueño</label>
    <p><?php echo e($cliente->nombre_dueno); ?></p>

    <label class="fw-bold">Teléfono</label>
    <p><?php echo e($cliente->telefono); ?></p>

     <label class="fw-bold">Dirección</label>
     <br>
      <p><?php echo e($cliente->direccion); ?></p>
     <br>
     <label class="fw-bold">Correo</label>
     <br>
     <p><?php echo e($cliente->correo); ?></p>
     <br>
     <br>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/clientes/show.blade.php ENDPATH**/ ?>