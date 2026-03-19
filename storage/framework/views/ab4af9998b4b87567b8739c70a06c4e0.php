<?php $__env->startSection('content'); ?>
    <h1>Hola estoy en editar de inventario</h1>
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
    <form action="<?php echo e(route('inventarios.update', $inventario->id_maquinas)); ?>" method="post" enctype="multipart/form-data">
         <?php echo csrf_field(); ?>
         <?php echo method_field('PUT'); ?>
         <h3>Ingresa el codigo qr</h3>
         <input type="text" name="codigqr" placeholder="Código QR del inventario" value="<?php echo e(old('codigqr', $inventario->codigqr)); ?>">
         <br>
         <h3>Maquina</h3>
         <input type="text" name="maquina" placeholder="Maquina" value="<?php echo e(old('maquina', $inventario->maquina)); ?>">
         <br>
            <h3>Nombre</h3>
         <input type="text" name="nombre" placeholder="Nombre" value="<?php echo e(old('nombre', $inventario->nombre)); ?>">
         <br>
         <h3>Serie</h3>
         <input type="text" name="serie" placeholder="serie" value="<?php echo e(old('serie', $inventario->serie)); ?>">
         <br>
         <h3>Marca</h3>
         <input type="text" name="marca" placeholder="Marca" value="<?php echo e(old('marca', $inventario->marca)); ?>">
         <br>
         <h3>Imagen de referencia para el inventario</h3>
         <label for="imagen_referencia">Seleccionar imagen:</label>
         <input type="file" name="imagen_referencia" id="imagen_referencia" accept="image/*">
         <br>
        <h3>Cliente</h3>
      
        <select name="id_cliente"> <option value="">Seleccione un cliente...</option>
             <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <option value="<?php echo e($cliente->id_cliente); ?>" <?php echo e(old('id_cliente', $inventario->id_cliente) == $cliente->id_cliente ? 'selected' : ''); ?>><?php echo e($cliente->razon_social); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
    </form>
<?php $__env->stopSection(); ?>
<!--
     	Campos de la base de datos(Inventario):   
    id_maquinas
    codigqr
    maquina
    nombre
    serie
    marca
    imagen_referencia
    id_cliente
    deleted_at
    id_usuario_elimino
    id_usuario_modifico
    created_at
    updated_at	
    -->
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/inventarios/edit.blade.php ENDPATH**/ ?>