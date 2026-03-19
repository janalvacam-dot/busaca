<?php $__env->startSection('content'); ?>
    <h1>Hola estoy en create de inventario</h1>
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
    <form action="<?php echo e(route('inventarios.store')); ?>" method="post" enctype="multipart/form-data">
         <?php echo csrf_field(); ?>
         <br>
         <h3>Maquina</h3>
         <input type="text" name="maquina" placeholder="Maquina" required>
         <br>
            <h3>Nombre</h3>
         <input type="text" name="nombre" placeholder="Nombre" required>
         <br>
         <h3>Serie</h3>
         <input type="text" name="serie" placeholder="serie" required>
         <br>
         <h3>Marca</h3>
         <input type="text" name="marca" placeholder="Marca" required>
         <br>
         <h3>Imagen de referencia para el inventario</h3>
         <label for="imagen_referencia">Seleccionar imagen:</label>
         <input type="file" name="imagen_referencia" id="imagen_referencia" accept="image/*">
         <br>
        <h3>Cliente</h3>
      
        <select name="id_cliente" required> <option value="">Seleccione un cliente...</option>
             <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <option value="<?php echo e($cliente->id_cliente); ?>"><?php echo e($cliente->razon_social); ?></option>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/inventarios/create.blade.php ENDPATH**/ ?>