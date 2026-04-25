<?php $__env->startSection('title','Candidatures'); ?>
<?php $__env->startSection('page-title','Candidatures reçues'); ?>
<?php $__env->startSection('page-subtitle','Gérez et traitez toutes les candidatures'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes les candidatures (<?php echo e($applications->total()); ?>)</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Étudiant</th><th>Offre</th><th>Filière</th><th>Match</th><th>Date</th><th>Statut actuel</th><th>Changer le statut</th></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <div style="font-weight:600;font-size:.85rem"><?php echo e($app->user->name); ?></div>
                    <div style="color:var(--muted);font-size:.72rem"><?php echo e($app->user->email); ?></div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.85rem"><?php echo e(Str::limit($app->offer->titre,28)); ?></div>
                    <div style="color:var(--muted);font-size:.72rem"><?php echo e($app->offer->entreprise); ?></div>
                </td>
                <td style="color:var(--muted);font-size:.82rem"><?php echo e($app->user->profile?->filiere ?: '—'); ?></td>
                <td>
                    <?php if($app->user->profile): ?>
                        <?php $sc = $app->offer->matchScore($app->user->profile) ?>
                        <span style="font-weight:700;font-size:.85rem;color:<?php echo e($sc>=70?'var(--accent)':($sc>=40?'var(--warning)':'var(--muted)')); ?>"><?php echo e($sc); ?>%</span>
                    <?php else: ?> <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td style="color:var(--muted);font-size:.8rem"><?php echo e($app->created_at->format('d/m/Y')); ?></td>
                <td><span class="badge badge-<?php echo e($app->statut_color); ?>"><?php echo e($app->statut_label); ?></span></td>
                <td>
                    <form action="<?php echo e(route('admin.applications.update', $app)); ?>" method="POST" style="display:flex;gap:.35rem;align-items:center">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <select name="statut" class="form-control" style="padding:.35rem .6rem;font-size:.76rem;width:auto;min-width:120px">
                            <?php $__currentLoopData = ['en_attente'=>'En attente','vue'=>'Vue','retenue'=>'Retenue','refusee'=>'Refusée','acceptee'=>'Acceptée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($v); ?>" <?php echo e($app->statut===$v?'selected':''); ?>><?php echo e($l); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button>
                    </form>
                </td>
            </tr>
            <?php if($app->lettre_motivation): ?>
            <tr>
                <td colspan="7" style="padding:.4rem 1rem .9rem;background:rgba(0,212,170,.015)">
                    <details>
                        <summary style="cursor:pointer;font-size:.74rem;color:var(--muted);font-weight:600;user-select:none">
                            <i class="fas fa-envelope-open-text"></i> Voir la lettre de motivation
                        </summary>
                        <div style="margin-top:.5rem;padding:.8rem;background:var(--bg);border-radius:.5rem;font-size:.82rem;color:var(--muted);line-height:1.65;border:1px solid var(--border)">
                            <?php echo e($app->lettre_motivation); ?>

                        </div>
                    </details>
                </td>
            </tr>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2.5rem">Aucune candidature reçue.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($applications->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/applications.blade.php ENDPATH**/ ?>