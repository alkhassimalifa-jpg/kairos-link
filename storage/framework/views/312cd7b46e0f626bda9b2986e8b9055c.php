<?php $__env->startSection('title','Mon Profil'); ?>
<?php $__env->startSection('page-title','Mon Profil'); ?>
<?php $__env->startSection('page-subtitle','Enrichissez votre profil pour augmenter vos chances'); ?>

<?php $__env->startSection('content'); ?>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;align-items:start">

    
    <div style="position:sticky;top:72px;display:flex;flex-direction:column;gap:1rem">
        <div class="card" style="text-align:center">
            <div style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--indigo));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#0a0e1a;margin:0 auto .9rem">
                <?php echo e(strtoupper(substr($user->name,0,2))); ?>

            </div>
            <div style="font-weight:800;font-size:1rem"><?php echo e($user->name); ?></div>
            <div style="color:var(--muted);font-size:.78rem;margin:.2rem 0 .75rem"><?php echo e($user->email); ?></div>
            <?php if($profile): ?>
            <div style="display:flex;gap:.35rem;flex-wrap:wrap;justify-content:center;margin-bottom:1.1rem">
                <?php if($profile->filiere): ?><span class="badge badge-blue"><?php echo e($profile->filiere); ?></span><?php endif; ?>
                <?php if($profile->niveau): ?><span class="badge badge-purple"><?php echo e($profile->niveau); ?></span><?php endif; ?>
            </div>
            
            <svg width="96" height="96" viewBox="0 0 96 96" style="display:block;margin:0 auto .4rem">
                <circle cx="48" cy="48" r="40" fill="none" stroke="var(--border)" stroke-width="7"/>
                <circle cx="48" cy="48" r="40" fill="none" stroke="var(--accent)" stroke-width="7"
                    stroke-dasharray="<?php echo e(round(2*3.14159*40,2)); ?>"
                    stroke-dashoffset="<?php echo e(round(2*3.14159*40*(1 - $profile->score/100),2)); ?>"
                    stroke-linecap="round" transform="rotate(-90 48 48)"/>
                <text x="48" y="54" text-anchor="middle" fill="var(--accent)"
                      font-family="Syne,sans-serif" font-size="15" font-weight="800">
                    <?php echo e(number_format($profile->score,0)); ?>%
                </text>
            </svg>
            <div style="font-size:.72rem;color:var(--muted);margin-bottom:1rem">Score d'attractivité</div>
            <?php endif; ?>
        </div>

        
        <?php if($profile): ?>
        <div class="card">
            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.65rem">Pour améliorer votre score</div>
            <?php $__currentLoopData = [['Bio',!!$profile->bio,10],['Téléphone',!!$profile->phone,5],['LinkedIn',!!$profile->linkedin,15],['GitHub',!!$profile->github,15],['Portfolio',!!$profile->portfolio,10]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lbl,$done,$pts]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.4rem;font-size:.8rem">
                <span style="display:flex;align-items:center;gap:.4rem;color:<?php echo e($done?'var(--text)':'var(--muted)'); ?>">
                    <i class="fas fa-<?php echo e($done?'check-circle':'circle'); ?>" style="color:<?php echo e($done?'var(--accent)':'var(--border)'); ?>;font-size:.85rem"></i><?php echo e($lbl); ?>

                </span>
                <span style="color:<?php echo e($done?'var(--muted)':'var(--warning)'); ?>;font-weight:600">+<?php echo e($pts); ?>%</span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="margin-top:.6rem;font-size:.72rem;color:var(--muted)">+3% par compétence ajoutée (max 30%)</div>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header"><span class="card-title">Modifier mes informations</span></div>

        <form action="<?php echo e(route('student.profile.update')); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.7rem">Informations personnelles</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-control" value="<?php echo e(old('name',$user->name)); ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone',$profile?->phone)); ?>" placeholder="+212 6 00 00 00 00">
                </div>
                <div class="form-group">
                    <label class="form-label">Filière</label>
                    <select name="filiere" class="form-control">
                        <?php $__currentLoopData = ['Informatique','Finance','Marketing','Droit','Gestion','Communication','Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($f); ?>" <?php echo e(old('filiere',$profile?->filiere)===$f?'selected':''); ?>><?php echo e($f); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Niveau</label>
                    <select name="niveau" class="form-control">
                        <?php $__currentLoopData = ['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($n); ?>" <?php echo e(old('niveau',$profile?->niveau)===$n?'selected':''); ?>><?php echo e($n); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group span-2">
                    <label class="form-label">Bio / Présentation</label>
                    <textarea name="bio" class="form-control" placeholder="Parlez de vous, de vos ambitions professionnelles..."><?php echo e(old('bio',$profile?->bio)); ?></textarea>
                </div>
            </div>

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin:1.1rem 0 .7rem">Liens professionnels</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-linkedin" style="color:#0A66C2"></i> LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control" value="<?php echo e(old('linkedin',$profile?->linkedin)); ?>" placeholder="https://linkedin.com/in/...">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-github"></i> GitHub</label>
                    <input type="url" name="github" class="form-control" value="<?php echo e(old('github',$profile?->github)); ?>" placeholder="https://github.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-globe" style="color:var(--indigo)"></i> Portfolio</label>
                    <input type="url" name="portfolio" class="form-control" value="<?php echo e(old('portfolio',$profile?->portfolio)); ?>" placeholder="https://monsite.com">
                </div>
            </div>

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin:1.1rem 0 .7rem">Compétences</div>
            <div class="form-group">
                <label class="form-label">Mes compétences</label>
                <input type="text" name="competences" class="form-control"
                    value="<?php echo e(old('competences', implode(', ', $profile?->competences ?? []))); ?>"
                    placeholder="Laravel, Vue.js, Python, SQL...">
                <div class="form-hint">Séparez chaque compétence par une virgule.</div>
            </div>

            <?php if(!empty($profile?->competences)): ?>
            <div style="display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:1rem">
                <?php $__currentLoopData = $profile->competences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="badge badge-accent" style="padding:.28rem .7rem"><?php echo e($sk); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <ul style="list-style:none"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
        </form>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/student/profile.blade.php ENDPATH**/ ?>