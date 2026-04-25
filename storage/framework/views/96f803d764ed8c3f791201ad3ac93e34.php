<?php $__env->startSection('title','Offres'); ?>
<?php $__env->startSection('page-title','Gestion des Offres'); ?>
<?php $__env->startSection('page-subtitle','Publiez et gérez les opportunités professionnelles'); ?>
<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('admin.offers.create')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvelle offre</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes les offres (<?php echo e($offers->total()); ?>)</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Offre</th><th>Type</th><th>Localisation</th><th>Filière cible</th><th>Limite</th><th>Candidatures</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><div style="font-weight:600;font-size:.875rem"><?php echo e($o->titre); ?></div><div style="color:var(--muted);font-size:.75rem"><?php echo e($o->entreprise); ?></div></td>
                <td><span class="badge badge-<?php echo e($o->type_badge_color); ?>"><?php echo e($o->type_label); ?></span></td>
                <td style="color:var(--muted);font-size:.82rem"><i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> <?php echo e($o->localisation); ?></td>
                <td style="font-size:.82rem;color:var(--muted)"><?php echo e($o->filiere_ciblee ?: '—'); ?></td>
                <td style="font-size:.8rem;color:var(--muted)"><?php echo e($o->date_limite?->format('d/m/Y') ?: '—'); ?></td>
                <td><span class="badge badge-accent"><?php echo e($o->applications_count); ?></span></td>
                <td><span class="badge badge-<?php echo e($o->statut==='active'?'green':($o->statut==='fermee'?'yellow':'gray')); ?>"><?php echo e(ucfirst($o->statut)); ?></span></td>
                <td>
                    <div style="display:flex;gap:.35rem">
                        <a href="<?php echo e(route('admin.offers.show',$o)); ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="<?php echo e(route('admin.offers.edit',$o)); ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="<?php echo e(route('admin.offers.destroy',$o)); ?>" method="POST" onsubmit="return confirm('Supprimer cette offre ?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:2rem">Aucune offre.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($offers->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/offers/index.blade.php ENDPATH**/ ?>