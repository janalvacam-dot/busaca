

<?php $__env->startSection('content'); ?>
<div class="container">
    <form class="form" action="<?php echo e(route('perfil.update', $usuario->id_usuario)); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row">
            <div class="col-sm-4" style="margin-top: 50px;" >
                <div class="text-center">
                    <img src="<?php echo e($usuario->foto_perfil ? asset('imagenes/'.$usuario->foto_perfil) : 'http://ssl.gstatic.com/accounts/ui/avatar_2x.png'); ?>" 
                          class="rounded-circle img-thumbnail"  alt="avatar" style="width:50%;height:50%;" >
                    <input type="file" name="foto_perfil" class="text-center center-block" accept="image/*">
                </div>
                <hr><br>

                <div class="panel panel-default">
                    <div class="panel-heading">Detalles de la Cuenta <i class="glyphicon glyphicon-calendar"></i></div>
                    <div class="panel-body">
                        <strong>Registrado el:</strong> <br>
                       <?php echo e($usuario->created_at ?? 'No disponible'); ?>

                    </div>
                </div>

                <ul class="list-group">
                    <li class="list-group-item text-muted">Firma Digital <i class="glyphicon glyphicon-pencil"></i></li>
                    <li class="list-group-item text-center">
                        <?php if($usuario->firma_imagen): ?>
                            <img src="<?php echo e(asset('imagenes/' .$usuario->firma_imagen)); ?>" alt="Firma" class="img-responsive" style="margin: 0 auto; max-height: 80px;">
                        <?php else: ?>
                            <span class="text-muted">Sin firma registrada</span>
                        <?php endif; ?>
                       
                    </li>
                </ul>
            </div>
            <div class="col-sm-8" style="margin-top: 50px;">
                
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#home">Perfil</a></li>
                    <li><a data-toggle="tab" href="#configuracion">Configuración</a></li>
                </ul>

                <div class="tab-content">
                    
                    <div class="tab-pane active" id="home">
                        <hr>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <label for="nombre"><h4>Nombre</h4></label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo e($usuario->nombre ?? ''); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-6">
                                <label for="email"><h4>Email</h4></label>
                                <input type="email" class="form-control" name="correo" id="email" value="<?php echo e(old('correo', $usuario->correo)); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-6">
                                <label for="telefono"><h4>Teléfono</h4></label>
                                <input type="text" class="form-control" name="telefono" id="telefono" value="<?php echo e(old('telefono', $usuario->telefono ?? '')); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-6">
                                <label for="firma_imagen"><h4>Subir Firma (Imagen)</h4></label>
                                <input type="file" class="form-control" name="firma_imagen" accept="image/*">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <br>
                                <button class="btn btn-success" type="submit"><i class="glyphicon glyphicon-ok-sign"></i> Guardar</button>
                              
                            </div>
                        </div>
                        <div style="clear: both;"></div> 
                        <hr>
                    </div>

                </div>
            </div>
        </div>

    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/perfiles/index.blade.php ENDPATH**/ ?>