
<div class="row justify-content-center mt-5">
    <div class="col-md-5 mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            
            <div class="card-header bg-dark text-white text-center py-4 rounded-top-4">
                <h2 class="mb-0 fw-bold">Difer Trade</h2>
                <p class="mb-0 text-white-50">Acceso Seguro al Sistema</p>
            </div>

            <div class="card-body p-5 bg-white rounded-bottom-4">
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger shadow-sm border-0 border-start border-danger border-4">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login.post')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="form-floating mb-4">
                        <input type="email" class="form-control shadow-sm" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="name@example.com" required autofocus>
                        <label for="email text-muted">Correo Electrónico</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control shadow-sm" id="password" name="password" placeholder="Contraseña" required>
                        <label for="password text-muted">Contraseña</label>
                    </div>
                    
                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-primary btn-lg fw-bold shadow-sm" type="submit">
                            Iniciar Sesión <i class="bi bi-box-arrow-in-right ms-2"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/auth/login.blade.php ENDPATH**/ ?>