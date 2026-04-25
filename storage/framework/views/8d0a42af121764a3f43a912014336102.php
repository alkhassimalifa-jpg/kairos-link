<?php $__env->startSection('title','Analytiques'); ?>
<?php $__env->startSection('page-title','Analytiques'); ?>
<?php $__env->startSection('page-subtitle','Statistiques et indicateurs de la plateforme'); ?>

<?php $__env->startSection('content'); ?>
<?php
$typeColors  = ['stage'=>'blue','emploi'=>'green','alternance'=>'purple','freelance'=>'orange'];
$statutCols  = ['en_attente'=>'yellow','vue'=>'blue','retenue'=>'purple','refusee'=>'red','acceptee'=>'green'];
$statutLabels= ['en_attente'=>'En attente','vue'=>'Vue','retenue'=>'Retenue','refusee'=>'Refusée','acceptee'=>'Acceptée'];
$totalApps   = $appsByStatut->sum('count');
$totalStu    = $byFiliere->sum('count');
?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem">

    
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-graduation-cap" style="color:var(--accent)"></i> Étudiants par filière</span></div>
        <?php $__empty_1 = true; $__currentLoopData = $byFiliere; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $pct = $totalStu > 0 ? round($row->count / $totalStu * 100) : 0 ?>
            <div style="margin-bottom:.85rem">
                <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:.3rem">
                    <span><?php echo e($row->filiere ?: 'Non renseigné'); ?></span>
                    <span style="font-weight:700;color:var(--accent)"><?php echo e($row->count); ?> <span style="color:var(--muted);font-weight:400">(<?php echo e($pct); ?>%)</span></span>
                </div>
                <div class="match-bar"><div class="match-fill" style="width:<?php echo e($pct); ?>%"></div></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted);font-size:.85rem">Aucune donnée.</p>
        <?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-briefcase" style="color:var(--indigo)"></i> Offres par type</span></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
            <?php $__empty_1 = true; $__currentLoopData = $byType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="background:var(--bg);border-radius:.7rem;padding:1rem;text-align:center;border:1px solid var(--border)">
                <div style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:var(--accent)"><?php echo e($row->count); ?></div>
                <span class="badge badge-<?php echo e($typeColors[$row->type] ?? 'gray'); ?>" style="margin-top:.3rem"><?php echo e(ucfirst($row->type)); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted);font-size:.85rem;grid-column:1/-1">Aucune offre.</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-paper-plane" style="color:var(--warning)"></i> Candidatures par statut</span></div>
        <?php $__empty_1 = true; $__currentLoopData = $appsByStatut; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $pct = $totalApps > 0 ? round($row->count / $totalApps * 100) : 0 ?>
            <div style="margin-bottom:.85rem">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.3rem">
                    <span class="badge badge-<?php echo e($statutCols[$row->statut] ?? 'gray'); ?>"><?php echo e($statutLabels[$row->statut] ?? $row->statut); ?></span>
                    <span style="font-size:.84rem;font-weight:700"><?php echo e($row->count); ?> <span style="color:var(--muted);font-weight:400">(<?php echo e($pct); ?>%)</span></span>
                </div>
                <div class="match-bar"><div class="match-fill" style="width:<?php echo e($pct); ?>%"></div></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted);font-size:.85rem">Aucune candidature.</p>
        <?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-trophy" style="color:var(--warning)"></i> Top 5 — Score attractivité</span></div>
        <div style="display:flex;flex-direction:column;gap:.75rem">
            <?php $__empty_1 = true; $__currentLoopData = $topStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;align-items:center;gap:.85rem">
                <div style="width:30px;height:30px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:.78rem;font-weight:800;color:#0a0e1a;
                    background:<?php echo e($i===0?'linear-gradient(135deg,#f5a623,#f7c169)':($i===1?'linear-gradient(135deg,#94a3b8,#cbd5e1)':($i===2?'linear-gradient(135deg,#cd7c2f,#e5a062)':'var(--border)'))); ?>">
                    <?php echo e($i+1); ?>

                </div>
                <div style="flex:1">
                    <div style="font-weight:700;font-size:.88rem"><?php echo e($profile->user->name); ?></div>
                    <div style="color:var(--muted);font-size:.74rem"><?php echo e($profile->filiere); ?> · <?php echo e($profile->niveau); ?></div>
                </div>
                <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent);font-size:.95rem">
                    <?php echo e(number_format($profile->score,1)); ?>%
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted);font-size:.85rem">Aucun étudiant.</p>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/analytics.blade.php ENDPATH**/ ?>