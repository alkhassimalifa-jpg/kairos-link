<?php $__env->startSection('title','Offres disponibles'); ?>
<?php $__env->startSection('page-title','Offres disponibles'); ?>
<?php $__env->startSection('page-subtitle','Trouvez votre prochaine opportunité professionnelle'); ?>

<?php $__env->startSection('content'); ?>

<div class="card" style="margin-bottom:1.1rem">
    <form method="GET" action="<?php echo e(route('student.offers')); ?>" style="display:flex;gap:.85rem;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
            <label class="form-label">Recherche</label>
            <input type="text" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Titre, entreprise, ville...">
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Type</label>
            <select name="type" class="form-control">
                <option value="">Tous</option>
                <?php $__currentLoopData = ['stage'=>'Stage','emploi'=>'Emploi','alternance'=>'Alternance','freelance'=>'Freelance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v); ?>" <?php echo e(request('type')===$v?'selected':''); ?>><?php echo e($l); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div style="display:flex;gap:.4rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrer</button>
            <?php if(request('search') || request('type')): ?>
                <a href="<?php echo e(route('student.offers')); ?>" class="btn btn-secondary">×</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div style="color:var(--muted);font-size:.8rem;margin-bottom:.9rem">
    <strong style="color:var(--text)"><?php echo e($offers->count()); ?></strong> offre(s)
    <?php if(auth()->user()->profile): ?>
        · <span style="color:var(--accent)">classées par correspondance avec votre profil</span>
    <?php endif; ?>
</div>

<div class="offers-grid">
    <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <a href="<?php echo e(route('student.offers.show', $offer)); ?>" class="offer-card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:.65rem;margin-bottom:.7rem">
            <div style="flex:1">
                <div style="display:flex;gap:.3rem;flex-wrap:wrap;margin-bottom:.45rem">
                    <span class="badge badge-<?php echo e($offer->type_badge_color); ?>"><?php echo e($offer->type_label); ?></span>
                    <?php if(isset($offer->match_score) && $offer->match_score >= 70): ?>
                        <span class="badge badge-accent"><i class="fas fa-bolt" style="font-size:.58rem"></i> Recommandé</span>
                    <?php endif; ?>
                    <?php if(in_array($offer->id, $appliedIds)): ?>
                        <span class="badge badge-green"><i class="fas fa-check" style="font-size:.58rem"></i> Postulé</span>
                    <?php endif; ?>
                </div>
                <div style="font-weight:800;font-size:.9rem;margin-bottom:.15rem"><?php echo e($offer->titre); ?></div>
                <div style="color:var(--muted);font-size:.78rem"><?php echo e($offer->entreprise); ?></div>
            </div>
            <?php if(isset($offer->match_score)): ?>
            <div style="text-align:center;flex-shrink:0">
                <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;
                    color:<?php echo e($offer->match_score>=70?'var(--accent)':($offer->match_score>=40?'var(--warning)':'var(--muted)')); ?>">
                    <?php echo e($offer->match_score); ?>%
                </div>
                <div style="font-size:.62rem;color:var(--muted)">Match</div>
            </div>
            <?php endif; ?>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:.75rem;color:var(--muted);font-size:.76rem;margin-bottom:.65rem">
            <span><i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> <?php echo e($offer->localisation); ?></span>
            <?php if($offer->duree): ?><span><i class="fas fa-clock"></i> <?php echo e($offer->duree); ?></span><?php endif; ?>
            <?php if($offer->remuneration): ?><span><i class="fas fa-coins" style="color:#34d399"></i> <?php echo e($offer->remuneration); ?></span><?php endif; ?>
        </div>

        <?php if(!empty($offer->competences_requises)): ?>
        <div style="display:flex;gap:.28rem;flex-wrap:wrap;margin-bottom:.65rem">
            <?php $__currentLoopData = array_slice($offer->competences_requises,0,4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="badge badge-gray" style="font-size:.67rem"><?php echo e($sk); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(count($offer->competences_requises) > 4): ?>
                <span class="badge badge-gray" style="font-size:.67rem">+<?php echo e(count($offer->competences_requises)-4); ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if(isset($offer->match_score)): ?>
            <div class="match-bar"><div class="match-fill" style="width:<?php echo e($offer->match_score); ?>%"></div></div>
        <?php endif; ?>

        <?php if($offer->date_limite): ?>
        <div style="margin-top:.55rem;font-size:.71rem;color:var(--muted)">
            <i class="fas fa-calendar-alt"></i> Limite : <?php echo e($offer->date_limite->format('d/m/Y')); ?>

        </div>
        <?php endif; ?>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div style="grid-column:1/-1;text-align:center;color:var(--muted);padding:3rem">
        <i class="fas fa-search" style="font-size:2.5rem;display:block;margin-bottom:.9rem;opacity:.35"></i>
        <div style="font-weight:700;margin-bottom:.4rem">Aucune offre trouvée</div>
        <div style="font-size:.85rem">Essayez de modifier vos filtres de recherche.</div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/student/offers.blade.php ENDPATH**/ ?>