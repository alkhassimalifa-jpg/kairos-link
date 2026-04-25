<?php $__env->startSection('title','Étudiants'); ?>
<?php $__env->startSection('page-title','Étudiants inscrits'); ?>
<?php $__env->startSection('page-subtitle','Consultez et gérez les profils étudiants'); ?>

<?php $__env->startSection('content'); ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(268px,1fr));gap:1rem">
    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <a href="<?php echo e(route('admin.students.show', $student)); ?>"
       class="card"
       style="display:block;transition:all .2s;border-color:var(--border)"
       onmouseover="this.style.borderColor='var(--accent)';this.style.transform='translateY(-3px)'"
       onmouseout="this.style.borderColor='var(--border)';this.style.transform='none'">

        <div style="display:flex;align-items:center;gap:.85rem;margin-bottom:.9rem">
            <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--indigo));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:.9rem;font-weight:800;color:#0a0e1a;flex-shrink:0">
                <?php echo e(strtoupper(substr($student->name,0,2))); ?>

            </div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:var(--text)"><?php echo e($student->name); ?></div>
                <div style="color:var(--muted);font-size:.72rem"><?php echo e($student->email); ?></div>
            </div>
        </div>

        <?php if($student->profile): ?>
        <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:.75rem">
            <?php if($student->profile->filiere): ?><span class="badge badge-blue"><?php echo e($student->profile->filiere); ?></span><?php endif; ?>
            <?php if($student->profile->niveau): ?><span class="badge badge-purple"><?php echo e($student->profile->niveau); ?></span><?php endif; ?>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.35rem">
            <span style="font-size:.74rem;color:var(--muted)">Score attractivité</span>
            <span style="font-family:'Syne',sans-serif;font-weight:800;font-size:.9rem;color:var(--accent)"><?php echo e(number_format($student->profile->score,1)); ?>%</span>
        </div>
        <div class="match-bar"><div class="match-fill" style="width:<?php echo e(min(100,$student->profile->score)); ?>%"></div></div>
        <?php else: ?>
        <div style="font-size:.78rem;color:var(--muted)">Profil non complété</div>
        <?php endif; ?>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div style="grid-column:1/-1;text-align:center;color:var(--muted);padding:3rem">Aucun étudiant inscrit.</div>
    <?php endif; ?>
</div>

<div class="pagination"><?php echo e($students->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/students.blade.php ENDPATH**/ ?>