<?php $__env->startSection('content'); ?>
    <h1>Hola estoy en create de mantenimiento</h1>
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
    <form action="<?php echo e(route('mantenimientos.store')); ?>" method="post" enctype="multipart/form-data">
        
    <?php echo csrf_field(); ?>
    <select name="id_maquinas" required> <option value="">Seleccione una máquina...</option>
    <?php $__currentLoopData = $inventarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
        <option value="<?php echo e($inventario->id_maquinas); ?>"><?php echo e($inventario->nombre); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
   </select>
    <select name="id_cliente" required> <option value="">Seleccione un cliente...</option>
     <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($cliente->id_cliente); ?>"><?php echo e($cliente->razon_social); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
        <input type="date" name="fecha_mantenimiento">
        <h3>Observaciones</h3>
        <input type="text" name="observaciones">
        <textarea name="comentario"></textarea>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
    </form>
<?php $__env->stopSection(); ?>
 <!--
     	Campos de la base de datos(Mantenimientos): 
        id_mantenimiento	
        id_maquinas	id_cliente	
        fecha_mantenimiento	observaciones	
        comentario
        deleted_at
        id_usuario_elimino	
        id_usuario_modifico
        updated_at	
    -->
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/mantenimientos/create.blade.php ENDPATH**/ ?>