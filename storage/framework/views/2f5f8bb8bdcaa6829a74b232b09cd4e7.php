<?php $__env->startSection('title','Modifier l\'offre'); ?>
<?php $__env->startSection('page-title','Modifier l\'offre'); ?>
<?php $__env->startSection('page-subtitle', $offer->titre); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:680px">
    <form action="<?php echo e(route('admin.offers.update',$offer)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('admin.offers._form', ['offer' => $offer], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div style="display:flex;gap:.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
            <a href="<?php echo e(route('admin.offers.index')); ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/offers/edit.blade.php ENDPATH**/ ?>