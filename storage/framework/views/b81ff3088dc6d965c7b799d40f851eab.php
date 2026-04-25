<?php $__env->startSection('title','Mon Dashboard'); ?>
<?php $__env->startSection('page-title', 'Bonjour, ' . explode(' ', auth()->user()->name)[0] . ' 👋'); ?>
<?php $__env->startSection('page-subtitle','Voici vos opportunités recommandées'); ?>
<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('student.offers')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Explorer les offres</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<?php if($profile && $profile->score < 50): ?>
<div style="background:rgba(245,158,11,.07);border:1px solid rgba(245,158,11,.22);border-radius:.8rem;padding:.9rem 1.1rem;margin-bottom:1.4rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
    <div style="display:flex;align-items:center;gap:.7rem">
        <i class="fas fa-exclamation-triangle" style="color:var(--warning)"></i>
        <div>
            <div style="font-weight:700;font-size:.88rem">Complétez votre profil !</div>
            <div style="color:var(--muted);font-size:.78rem">Score actuel : <strong style="color:var(--warning)"><?php echo e(number_format($profile->score,0)); ?>%</strong> — Un profil complet augmente vos chances d'être contacté.</div>
        </div>
    </div>
    <a href="<?php echo e(route('student.profile')); ?>" class="btn btn-secondary btn-sm">Compléter</a>
</div>
<?php endif; ?>


<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,212,170,.12);color:var(--accent)"><i class="fas fa-star"></i></div>
        <div><div class="stat-value"><?php echo e($profile ? number_format($profile->score,0) : 0); ?>%</div><div class="stat-label">Score attractivité</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(99,102,241,.12);color:#a78bfa"><i class="fas fa-paper-plane"></i></div>
        <div><div class="stat-value"><?php echo e(auth()->user()->applications->count()); ?></div><div class="stat-label">Candidatures envoyées</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#34d399"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value"><?php echo e(auth()->user()->applications->where('statut','acceptee')->count()); ?></div><div class="stat-label">Acceptées</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.12);color:#fbbf24"><i class="fas fa-clock"></i></div>
        <div><div class="stat-value"><?php echo e(auth()->user()->applications->where('statut','en_attente')->count()); ?></div><div class="stat-label">En attente</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem">

    
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.85rem">
            <h3 style="font-size:.95rem;font-weight:700">✨ Recommandées pour vous</h3>
            <a href="<?php echo e(route('student.offers')); ?>" class="btn btn-secondary btn-sm">Voir toutes</a>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $recommendedOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('student.offers.show', $offer)); ?>" class="offer-card" style="margin-bottom:.75rem">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:.75rem">
                <div style="flex:1">
                    <div style="display:flex;gap:.35rem;margin-bottom:.4rem;flex-wrap:wrap">
                        <span class="badge badge-<?php echo e($offer->type_badge_color); ?>"><?php echo e($offer->type_label); ?></span>
                        <?php if($offer->match_score >= 70): ?><span class="badge badge-accent"><i class="fas fa-bolt" style="font-size:.6rem"></i> Excellent match</span><?php endif; ?>
                    </div>
                    <div style="font-weight:700;font-size:.92rem;margin-bottom:.2rem"><?php echo e($offer->titre); ?></div>
                    <div style="color:var(--muted);font-size:.8rem;margin-bottom:.55rem">
                        <?php echo e($offer->entreprise); ?> · <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> <?php echo e($offer->localisation); ?>

                    </div>
                    <?php if(!empty($offer->competences_requises)): ?>
                    <div style="display:flex;gap:.3rem;flex-wrap:wrap">
                        <?php $__currentLoopData = array_slice($offer->competences_requises,0,3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge badge-gray" style="font-size:.68rem"><?php echo e($sk); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div style="text-align:center;flex-shrink:0;background:var(--bg);border-radius:.65rem;padding:.6rem .75rem;border:1px solid var(--border)">
                    <div style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800;color:var(--accent)"><?php echo e($offer->match_score); ?>%</div>
                    <div style="font-size:.62rem;color:var(--muted)">Match</div>
                </div>
            </div>
            <div class="match-bar" style="margin-top:.75rem"><div class="match-fill" style="width:<?php echo e($offer->match_score); ?>%"></div></div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card" style="text-align:center;color:var(--muted);padding:2.5rem">
            <i class="fas fa-search" style="font-size:2rem;display:block;margin-bottom:.75rem;opacity:.4"></i>
            <div style="font-weight:700;margin-bottom:.4rem">Pas encore de recommandations</div>
            <div style="font-size:.83rem;margin-bottom:1.1rem">Complétez votre profil pour obtenir des offres personnalisées.</div>
            <a href="<?php echo e(route('student.profile')); ?>" class="btn btn-primary btn-sm">Compléter mon profil</a>
        </div>
        <?php endif; ?>
    </div>

    
    <div>
        <div style="margin-bottom:.85rem">
            <h3 style="font-size:.95rem;font-weight:700">Mes dernières candidatures</h3>
        </div>
        <div style="display:flex;flex-direction:column;gap:.65rem">
            <?php $__empty_1 = true; $__currentLoopData = $recentApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card" style="padding:.9rem">
                <div style="font-weight:700;font-size:.85rem;margin-bottom:.2rem"><?php echo e(Str::limit($app->offer->titre,26)); ?></div>
                <div style="color:var(--muted);font-size:.76rem;margin-bottom:.55rem"><?php echo e($app->offer->entreprise); ?></div>
                <div style="display:flex;align-items:center;justify-content:space-between">
                    <span class="badge badge-<?php echo e($app->statut_color); ?>"><?php echo e($app->statut_label); ?></span>
                    <span style="font-size:.68rem;color:var(--muted)"><?php echo e($app->created_at->diffForHumans()); ?></span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card" style="text-align:center;color:var(--muted);padding:1.5rem;font-size:.83rem">
                <i class="fas fa-inbox" style="display:block;font-size:1.4rem;margin-bottom:.5rem;opacity:.4"></i>
                Aucune candidature envoyée.
            </div>
            <?php endif; ?>

            <?php if($recentApplications->count()): ?>
            <a href="<?php echo e(route('student.applications')); ?>" class="btn btn-secondary" style="justify-content:center;font-size:.8rem">
                Voir toutes mes candidatures
            </a>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/student/dashboard.blade.php ENDPATH**/ ?>