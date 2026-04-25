<div class="form-grid">

    <div class="form-group span-2">
        <label class="form-label">Titre du poste *</label>
        <input type="text" name="titre" class="form-control"
               value="<?php echo e(old('titre', $offer->titre ?? '')); ?>"
               placeholder="Ex : Développeur Full Stack Laravel" required>
    </div>

    <div class="form-group">
        <label class="form-label">Entreprise *</label>
        <input type="text" name="entreprise" class="form-control"
               value="<?php echo e(old('entreprise', $offer->entreprise ?? '')); ?>"
               placeholder="Nom de l'entreprise" required>
    </div>

    <div class="form-group">
        <label class="form-label">Type d'offre *</label>
        <select name="type" class="form-control" required>
            <option value="">Choisir...</option>
            <?php $__currentLoopData = ['stage'=>'Stage','emploi'=>'Emploi','alternance'=>'Alternance','freelance'=>'Freelance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php echo e(old('type', $offer->type ?? '')===$val ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group">
        <label class="form-label">Localisation *</label>
        <input type="text" name="localisation" class="form-control"
               value="<?php echo e(old('localisation', $offer->localisation ?? '')); ?>"
               placeholder="Ville, Pays" required>
    </div>

    <div class="form-group">
        <label class="form-label">Statut</label>
        <select name="statut" class="form-control">
            <?php $__currentLoopData = ['active'=>'Active','fermee'=>'Fermée','archivee'=>'Archivée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php echo e(old('statut', $offer->statut ?? 'active')===$val ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group span-2">
        <label class="form-label">Description du poste *</label>
        <textarea name="description" class="form-control" style="min-height:130px"
                  placeholder="Décrivez le poste, les missions, le profil recherché..." required><?php echo e(old('description', $offer->description ?? '')); ?></textarea>
    </div>

    <div class="form-group span-2">
        <label class="form-label">Compétences requises</label>
        <input type="text" name="competences_requises" class="form-control"
               value="<?php echo e(old('competences_requises', isset($offer) ? implode(', ', $offer->competences_requises ?? []) : '')); ?>"
               placeholder="Laravel, Vue.js, MySQL  (séparées par des virgules)">
        <div class="form-hint">Séparez chaque compétence par une virgule.</div>
    </div>

    <div class="form-group">
        <label class="form-label">Filière ciblée</label>
        <select name="filiere_ciblee" class="form-control">
            <option value="">Toutes les filières</option>
            <?php $__currentLoopData = ['Informatique','Finance','Marketing','Droit','Gestion','Communication']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($f); ?>" <?php echo e(old('filiere_ciblee', $offer->filiere_ciblee ?? '')===$f ? 'selected' : ''); ?>><?php echo e($f); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group">
        <label class="form-label">Niveau ciblé</label>
        <select name="niveau_cible" class="form-control">
            <option value="">Tous les niveaux</option>
            <?php $__currentLoopData = ['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($n); ?>" <?php echo e(old('niveau_cible', $offer->niveau_cible ?? '')===$n ? 'selected' : ''); ?>><?php echo e($n); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group">
        <label class="form-label">Durée</label>
        <input type="text" name="duree" class="form-control"
               value="<?php echo e(old('duree', $offer->duree ?? '')); ?>"
               placeholder="Ex : 6 mois, CDI, 1 an">
    </div>

    <div class="form-group">
        <label class="form-label">Rémunération</label>
        <input type="text" name="remuneration" class="form-control"
               value="<?php echo e(old('remuneration', $offer->remuneration ?? '')); ?>"
               placeholder="Ex : 3 000 MAD / mois">
    </div>

    <div class="form-group">
        <label class="form-label">Date limite de candidature</label>
        <input type="date" name="date_limite" class="form-control"
               value="<?php echo e(old('date_limite', isset($offer) ? $offer->date_limite?->format('Y-m-d') : '')); ?>">
    </div>

</div>

<?php if($errors->any()): ?>
    <div class="alert alert-error" style="margin-top:.75rem">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="list-style:none">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/admin/offers/_form.blade.php ENDPATH**/ ?>