<?php $__env->startSection('content'); ?>
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ <?php echo e(auth()->user()->rol ?? 'NO EXISTE LA COLUMNA'); ?> ]
</div>
     <h1>Hola estoy en edit de clientes</h1>
      <a href="<?php echo e(route('clientes.index')); ?>" class="btn btn-secondary">Volver al Inventario Activo</a>
     <br>
    <?php if($errors->any()): ?>
        <div style="color: red;">
            <strong>Opps!</strong> 
            Hay algunos problemas con los datos ingresados.
            <br><br>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="<?php echo e(route('clientes.update', $cliente->id_cliente)); ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <br>
     <div class="mb-3">
    <label class="form-label fw-bold">Razón Social </label>
    <input type="text" name="razon_social" class="form-control" value="<?php echo e($cliente->razon_social); ?>">
    </div>

   <div class="mb-3">
         <label class="form-label fw-bold">Nombre del Dueño</label>
         <input type="text" name="nombre_dueno" class="form-control" value="<?php echo e($cliente->nombre_dueno); ?>">
     </div>
    <div class="mb-3">
         <label class="form-label fw-bold">Dirección</label>
         <input type="text" name="direccion" class="form-control" value="<?php echo e($cliente->direccion); ?>">
     </div>
   <div class="mb-3">
         <label class="form-label fw-bold">Teléfono (obligatorio)</label>
         <input type="text" name="telefono" class="form-control" value="<?php echo e($cliente->telefono); ?>" placeholder="Ej. 5512345678" required>
   </div>
   <div class="mb-3">
          <label class="form-label fw-bold">Correo (opcional)</label>
         <input type="email" name="correo" class="form-control" value="<?php echo e($cliente->correo); ?>" placeholder="Ej. juan@empresa.com">
  </div>
      <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/clientes/edit.blade.php ENDPATH**/ ?>