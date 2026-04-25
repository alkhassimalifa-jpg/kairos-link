<?php $__env->startSection('title','Tableau de bord'); ?>
<?php $__env->startSection('page-title','Tableau de bord'); ?>
<?php $__env->startSection('page-subtitle','Vue d\'ensemble de la plateforme Kairos Link'); ?>
<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('admin.offers.create')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvelle offre</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,212,170,.12);color:var(--accent)"><i class="fas fa-users"></i></div>
        <div><div class="stat-value"><?php echo e($stats['total_students']); ?></div><div class="stat-label">Étudiants inscrits</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(99,102,241,.12);color:#a78bfa"><i class="fas fa-briefcase"></i></div>
        <div><div class="stat-value"><?php echo e($stats['total_offers']); ?></div><div class="stat-label">Offres actives</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.12);color:#fbbf24"><i class="fas fa-paper-plane"></i></div>
        <div><div class="stat-value"><?php echo e($stats['total_applications']); ?></div><div class="stat-label">Candidatures reçues</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#34d399"><i class="fas fa-check-double"></i></div>
        <div><div class="stat-value"><?php echo e($stats['accepted']); ?></div><div class="stat-label">Acceptées</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Offres récentes</span>
            <a href="<?php echo e(route('admin.offers.index')); ?>" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Offre</th><th>Type</th><th>Statut</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><div style="font-weight:600;font-size:.85rem"><?php echo e($o->titre); ?></div><div style="color:var(--muted);font-size:.74rem"><?php echo e($o->entreprise); ?></div></td>
                    <td><span class="badge badge-<?php echo e($o->type_badge_color); ?>"><?php echo e($o->type_label); ?></span></td>
                    <td><span class="badge badge-<?php echo e($o->statut==='active'?'green':'gray'); ?>"><?php echo e(ucfirst($o->statut)); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune offre.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Candidatures récentes</span>
            <a href="<?php echo e(route('admin.applications')); ?>" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Étudiant</th><th>Offre</th><th>Statut</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-weight:600;font-size:.85rem"><?php echo e($app->user->name); ?></td>
                    <td style="color:var(--muted);font-size:.8rem"><?php echo e(Str::limit($app->offer->titre,24)); ?></td>
                    <td><span class="badge badge-<?php echo e($app->statut_color); ?>"><?php echo e($app->statut_label); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune candidature.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>