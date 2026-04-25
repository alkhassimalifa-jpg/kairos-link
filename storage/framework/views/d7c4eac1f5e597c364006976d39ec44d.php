<?php $__env->startSection('title','Nouvelle offre'); ?>
<?php $__env->startSection('page-title','Créer une offre'); ?>
<?php $__env->startSection('page-subtitle','Publiez une nouvelle opportunité professionnelle'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:680px">
    <form action="<?php echo e(route('admin.offers.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('admin.offers._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div style="display:flex;gap:.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Publier l'offre</button>
            <a href="<?php echo e(route('admin.offers.index')); ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/offers/create.blade.php ENDPATH**/ ?>