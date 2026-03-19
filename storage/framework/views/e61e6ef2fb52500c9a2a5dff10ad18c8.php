<?php $__env->startSection('content'); ?>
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
      <h1>Hola estoy en crreate de clientes</h1>
      <br>
      <form action="<?php echo e(route('clientes.store')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
    <label class="form-label fw-bold">Razón Social (Opcional)</label>
    <input type="text" name="razon_social" class="form-control" placeholder="Ej. Empresa S.A. de C.V.">
</div>

    <div class="mb-3">
        <label class="form-label fw-bold">Nombre del Dueño (Opcional)</label>
         <input type="text" name="nombre_dueno" class="form-control" placeholder="Ej. Juan Pérez">
    </div>
    <div class="mb-3">
         <label class="form-label fw-bold">Dirección</label>
         <input type="text" name="direccion" class="form-control" placeholder="Ej. Calle Falsa 123, Ciudad, Mexico" required>
     </div>
    <div class="mb-3">
         <label class="form-label fw-bold">Teléfono (obligatorio)</label>
         <input type="text" name="telefono" class="form-control" placeholder="Ej. 5512345678" required>
    </div>
    <div class="mb-3">
            <label class="form-label fw-bold">Correo (opcional)</label>
            <input type="email" name="correo" class="form-control" placeholder="Ej. juan@empresa.com">
    </div>
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Guardar registro</button>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/clientes/create.blade.php ENDPATH**/ ?>