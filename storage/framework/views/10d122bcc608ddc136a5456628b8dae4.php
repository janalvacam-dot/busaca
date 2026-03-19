

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-4 max-w-4xl mx-auto">
    
    <h1 class="text-3xl font-bold text-gray-800 mb-6 italic">Mi Perfil</h1>
<form action="submit" method="post">
    <div class="bg-white rounded-2xl shadow-sm border-t-8 border-[#0F2041] p-8">
        <div class="flex flex-col md:flex-row items-center gap-8">
            
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-gray-900"><?php echo e($usuario->nombre ?? 'Sin Nombre'); ?></h2>
                 <span class="text-sm font-bold text-gray-400 uppercase tracking-wider"><?php echo e($usuario->rol); ?></span>
                <br>
                <p>Foto de perfil</p>
                <input type="file" name="imagen_referencia" id="imagen_referencia" accept="image/*">
                 <br>
                <p>Correo electrónico</p>
                <input type="text" name="correo" value="<?php echo e(old('correo',$usuario->correo)); ?>">
                 <br>
                <p>Teléfono</p>
                 <input type="phone" name="telefono" value="<?php echo e(old('telefono',$usuario->telefono)); ?>">
                 <br>       
         
                <p>Firma</p>
                <input type="file" name="firma_imagen" id="firma_imagen" accept="image/*">
                 <br>      
            </div>

        </div>
    </div>
    <button type="submit">Guardar Cambios</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/perfil/index.blade.php ENDPATH**/ ?>