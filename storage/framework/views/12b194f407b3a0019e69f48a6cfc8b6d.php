<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detalles de la Máquina: <?php echo e($inventario->nombre); ?></h5>
            <a href="<?php echo e(route('inventarios.index')); ?>" class="btn btn-sm btn-light">Volver</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <div class="bg-light rounded p-4 border">
                        <i class="bi bi-cpu" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-2">Imagen: <?php echo e($inventario->imagen_referencia); ?></p>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table table-sm">
                        <tr><th>ID de Máquina:</th><td><?php echo e($inventario->id_maquinas); ?></td></tr>
                        <tr><th>Serie:</th><td><span class="badge bg-info text-dark"><?php echo e($inventario->serie); ?></span></td></tr>
                        <tr><th>Marca:</th><td><?php echo e($inventario->marca); ?></td></tr>
                        <tr><th>Código QR:</th><td><code class="text-break"><?php echo e($inventario->codigqr); ?></code></td></tr>
                        <tr><th>Creado el:</th><td><?php echo e($inventario->created_at); ?></td></tr>
                        <tr><th>Cliente:</th><td><?php echo e($inventario->cliente->razon_social ?? 'N/A'); ?></td></tr>
                    </table>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="button" class="btn btn-warning text-dark fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#previewModal">
                    <i class="bi bi-qr-code-scan"></i> Pre-visualizar Tarjeta de la Máquina
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="previewModalLabel"><i class="bi bi-card-heading"></i> Tarjeta de Máquina</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
              
                <div class="card border-dark mx-auto" style="max-width: 320px; border-width: 2px;">
                    <div class="card-header bg-secondary text-white fw-bold">
                        DIFER TRADE
                    </div>
                    <div class="card-body">
                        <h6 class="card-title fw-bold text-uppercase"><?php echo e($inventario->nombre); ?></h6>
                        <div class="my-3">
                            <?php echo \QrCode::size(120)->generate(route('qr.escanear', $inventario->codigqr)); ?>

                        </div>
                        <p class="mb-1 small"><strong>Serie:</strong> <?php echo e($inventario->serie); ?></p>
                        <p class="mb-1 small"><strong>Marca:</strong> <?php echo e($inventario->marca); ?></p>
                        <p class="mb-0 small"><strong>Código:</strong> <?php echo e($inventario->codigqr); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(session('show_preview')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        previewModal.show();
    });
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khriz\Downloads\proyecto_difer_trade\SIRyMM.DT\sistem_control\resources\views/inventarios/show.blade.php ENDPATH**/ ?>