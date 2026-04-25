<?php $__env->startSection('title','Mes Candidatures'); ?>
<?php $__env->startSection('page-title','Mes Candidatures'); ?>
<?php $__env->startSection('page-subtitle','Suivez l\'avancement de toutes vos candidatures'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes mes candidatures (<?php echo e($applications->total()); ?>)</span>
        <a href="<?php echo e(route('student.offers')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Explorer les offres</a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div style="background:var(--bg);border-radius:.75rem;padding:1.1rem;margin-bottom:.75rem;border:1px solid var(--border)">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:.85rem">
            <div style="flex:1">
                <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:.4rem">
                    <span class="badge badge-<?php echo e($app->offer->type_badge_color); ?>"><?php echo e($app->offer->type_label); ?></span>
                    <span class="badge badge-<?php echo e($app->statut_color); ?>"><?php echo e($app->statut_label); ?></span>
                </div>
                <div style="font-weight:800;font-size:.95rem;margin-bottom:.2rem"><?php echo e($app->offer->titre); ?></div>
                <div style="color:var(--muted);font-size:.82rem">
                    <?php echo e($app->offer->entreprise); ?> · <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> <?php echo e($app->offer->localisation); ?>

                </div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:.72rem;color:var(--muted)">Postulé le</div>
                <div style="font-weight:700;font-size:.85rem"><?php echo e($app->created_at->format('d/m/Y')); ?></div>
                <div style="font-size:.7rem;color:var(--muted)"><?php echo e($app->created_at->diffForHumans()); ?></div>
            </div>
        </div>

        
        <?php
            $steps = ['en_attente','vue','retenue','acceptee'];
            $curIdx = array_search($app->statut, $steps);
            $refused = $app->statut === 'refusee';
        ?>

        <?php if($refused): ?>
        <div style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--danger);background:rgba(239,68,68,.07);border-radius:.5rem;padding:.65rem .85rem;border:1px solid rgba(239,68,68,.18)">
            <i class="fas fa-times-circle"></i>
            Candidature non retenue
            <?php if($app->commentaire_admin): ?> · <span style="color:var(--muted)"><?php echo e($app->commentaire_admin); ?></span> <?php endif; ?>
        </div>
        <?php else: ?>
        <div style="display:flex;align-items:center">
            <?php $__currentLoopData = ['En attente','Vue','Retenue','Acceptée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;flex:1">
                <div style="display:flex;flex-direction:column;align-items:center;gap:.22rem">
                    <div style="width:22px;height:22px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.6rem;
                        background:<?php echo e($curIdx !== false && $i <= $curIdx ? 'var(--accent)' : 'var(--border)'); ?>;
                        color:<?php echo e($curIdx !== false && $i <= $curIdx ? '#0a0e1a' : 'var(--muted)'); ?>">
                        <?php if($curIdx !== false && $i < $curIdx): ?><i class="fas fa-check"></i>
                        <?php elseif($curIdx !== false && $i === $curIdx): ?>●
                        <?php endif; ?>
                    </div>
                    <div style="font-size:.62rem;white-space:nowrap;
                        color:<?php echo e($curIdx !== false && $i <= $curIdx ? 'var(--accent)' : 'var(--muted)'); ?>">
                        <?php echo e($lbl); ?>

                    </div>
                </div>
                <?php if($i < 3): ?>
                <div style="flex:1;height:2px;margin-bottom:1.1rem;
                    background:<?php echo e($curIdx !== false && $i < $curIdx ? 'var(--accent)' : 'var(--border)'); ?>"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <?php if($app->lettre_motivation): ?>
        <details style="margin-top:.75rem">
            <summary style="cursor:pointer;font-size:.76rem;color:var(--muted);font-weight:600;user-select:none">
                <i class="fas fa-envelope-open-text"></i> Voir ma lettre de motivation
            </summary>
            <div style="margin-top:.45rem;padding:.75rem;background:var(--card);border-radius:.5rem;font-size:.8rem;color:var(--muted);line-height:1.65;border:1px solid var(--border)">
                <?php echo e($app->lettre_motivation); ?>

            </div>
        </details>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div style="text-align:center;color:var(--muted);padding:3rem">
        <i class="fas fa-inbox" style="font-size:2.5rem;display:block;margin-bottom:1rem;opacity:.35"></i>
        <div style="font-weight:700;margin-bottom:.4rem;font-size:.95rem">Aucune candidature envoyée</div>
        <div style="font-size:.83rem;margin-bottom:1.25rem">Explorez les offres et postulez en un clic !</div>
        <a href="<?php echo e(route('student.offers')); ?>" class="btn btn-primary"><i class="fas fa-search"></i> Explorer les offres</a>
    </div>
    <?php endif; ?>

    <?php if($applications->count()): ?>
        <div class="pagination"><?php echo e($applications->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/student/applications.blade.php ENDPATH**/ ?>