<?php $__env->startSection('title', $offer->titre); ?>
<?php $__env->startSection('page-title', $offer->titre); ?>
<?php $__env->startSection('page-subtitle', $offer->entreprise . ' · ' . $offer->localisation); ?>
<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('admin.offers.edit', $offer)); ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i> Modifier</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;align-items:start">

    
    <div style="display:flex;flex-direction:column;gap:1.25rem">

        
        <div class="card">
            <div class="card-header">
                <span class="card-title">Détails de l'offre</span>
                <span class="badge badge-<?php echo e($offer->type_badge_color); ?>"><?php echo e($offer->type_label); ?></span>
            </div>

            <p style="color:var(--muted);line-height:1.8;font-size:.875rem;white-space:pre-wrap"><?php echo e($offer->description); ?></p>

            <?php if(!empty($offer->competences_requises)): ?>
            <div style="margin-top:1.1rem">
                <div style="font-size:.7rem;font-weight:700;color:var(--muted);letter-spacing:.07em;text-transform:uppercase;margin-bottom:.5rem">Compétences requises</div>
                <div style="display:flex;flex-wrap:wrap;gap:.35rem">
                    <?php $__currentLoopData = $offer->competences_requises; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="badge badge-accent"><?php echo e($sk); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.25rem">
                <?php $__currentLoopData = [['Durée',$offer->duree],['Rémunération',$offer->remuneration],['Filière cible',$offer->filiere_ciblee],['Niveau cible',$offer->niveau_cible],['Date limite',$offer->date_limite?->format('d/m/Y')]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lbl,$val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($val): ?>
                <div style="background:var(--bg);border-radius:.6rem;padding:.85rem">
                    <div style="font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem"><?php echo e($lbl); ?></div>
                    <div style="font-weight:600;font-size:.88rem"><?php echo e($val); ?></div>
                </div>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="card">
            <div class="card-header">
                <span class="card-title">Candidatures reçues (<?php echo e($offer->applications->count()); ?>)</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Étudiant</th><th>Filière</th><th>Match</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $offer->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:.85rem"><?php echo e($app->user->name); ?></div>
                            <div style="color:var(--muted);font-size:.74rem"><?php echo e($app->user->email); ?></div>
                        </td>
                        <td style="color:var(--muted);font-size:.82rem"><?php echo e($app->user->profile?->filiere ?: '—'); ?></td>
                        <td>
                            <?php if($app->user->profile): ?>
                                <?php $sc = $offer->matchScore($app->user->profile) ?>
                                <span style="font-weight:700;color:<?php echo e($sc>=70?'var(--accent)':($sc>=40?'var(--warning)':'var(--muted)')); ?>"><?php echo e($sc); ?>%</span>
                            <?php else: ?> —
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-<?php echo e($app->statut_color); ?>"><?php echo e($app->statut_label); ?></span></td>
                        <td style="color:var(--muted);font-size:.78rem"><?php echo e($app->created_at->format('d/m/Y')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune candidature reçue.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div class="card" style="position:sticky;top:72px">
        <div class="card-title" style="margin-bottom:1rem">Résumé</div>
        <div style="display:flex;flex-direction:column;gap:.65rem;font-size:.85rem">
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Statut</span>
                <span class="badge badge-<?php echo e($offer->statut==='active'?'green':($offer->statut==='fermee'?'yellow':'gray')); ?>"><?php echo e(ucfirst($offer->statut)); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Candidatures</span><strong><?php echo e($offer->applications->count()); ?></strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Publiée le</span><span><?php echo e($offer->created_at->format('d/m/Y')); ?></span></div>
        </div>
        <div style="margin-top:1.1rem;padding-top:1rem;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:.5rem">
            <a href="<?php echo e(route('admin.offers.edit',$offer)); ?>" class="btn btn-primary" style="justify-content:center"><i class="fas fa-edit"></i> Modifier</a>
            <a href="<?php echo e(route('admin.offers.index')); ?>" class="btn btn-secondary" style="justify-content:center"><i class="fas fa-list"></i> Retour à la liste</a>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/offers/show.blade.php ENDPATH**/ ?>