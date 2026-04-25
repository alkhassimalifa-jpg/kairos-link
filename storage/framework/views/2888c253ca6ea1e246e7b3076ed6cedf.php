<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Kairos Link</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#0a0e1a;--card:#161d2e;--border:#1e2d42;--accent:#00d4aa;--indigo:#6366f1;--text:#e2e8f0;--muted:#64748b}
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background-image:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(99,102,241,.07) 0%,transparent 65%)}
        h2{font-family:'Syne',sans-serif}
        .wrap{width:100%;max-width:480px}
        .brand{text-align:center;margin-bottom:1.75rem}
        .brand-name{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;background:linear-gradient(135deg,var(--accent),var(--indigo));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .brand-sub{color:var(--muted);font-size:.82rem;margin-top:.2rem}
        .card{background:var(--card);border:1px solid var(--border);border-radius:1.1rem;padding:1.85rem}
        .card h2{font-size:1.35rem;margin-bottom:.3rem}
        .sub{color:var(--muted);font-size:.85rem;margin-bottom:1.6rem}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
        .span-2{grid-column:1/-1}
        .form-group{margin-bottom:0}
        .form-label{display:block;font-size:.78rem;font-weight:600;color:var(--muted);margin-bottom:.38rem}
        .input-wrap{position:relative}
        .icon{position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.82rem}
        .form-control{width:100%;padding:.68rem .9rem .68rem 2.4rem;background:var(--bg);border:1px solid var(--border);border-radius:.55rem;color:var(--text);font-size:.85rem;font-family:'DM Sans',sans-serif;transition:border-color .15s,box-shadow .15s}
        .form-control:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(0,212,170,.12)}
        select.form-control option{background:var(--bg)}
        .divider{grid-column:1/-1;display:flex;align-items:center;gap:.65rem;color:var(--muted);font-size:.73rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;margin:.25rem 0}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border)}
        .btn-submit{width:100%;padding:.8rem;border:none;border-radius:.6rem;background:linear-gradient(135deg,var(--accent),#00b894);color:#0a0e1a;font-family:'Syne',sans-serif;font-size:.95rem;font-weight:800;cursor:pointer;transition:all .15s;margin-top:1.1rem}
        .btn-submit:hover{opacity:.88;box-shadow:0 4px 18px rgba(0,212,170,.3)}
        .footer-link{text-align:center;margin-top:1.1rem;font-size:.83rem;color:var(--muted)}
        .footer-link a{color:var(--accent);font-weight:600}
        .alert-err{padding:.7rem 1rem;border-radius:.55rem;margin-bottom:1.2rem;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);color:#f87171;font-size:.83rem}
        .alert-err li{margin-left:1.1rem;margin-top:.25rem}
        .back-link{display:block;text-align:center;margin-top:1.2rem;font-size:.78rem;color:var(--muted)}
        .back-link:hover{color:var(--text)}
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <div class="brand-name">⚡ Kairos Link</div>
        <div class="brand-sub">Créez votre profil étudiant</div>
    </div>

    <div class="card">
        <h2>Inscription</h2>
        <p class="sub">Rejoignez la plateforme et trouvez votre opportunité</p>

        <?php if($errors->any()): ?>
            <div class="alert-err"><i class="fas fa-exclamation-circle"></i> Veuillez corriger les erreurs :
                <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('register.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-grid">
                <div class="form-group span-2">
                    <label class="form-label">Nom complet</label>
                    <div class="input-wrap"><i class="fas fa-user icon"></i>
                    <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" placeholder="Prénom Nom" required autofocus></div>
                </div>
                <div class="form-group span-2">
                    <label class="form-label">Adresse e-mail</label>
                    <div class="input-wrap"><i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="vous@etudiant.com" required></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <div class="input-wrap"><i class="fas fa-lock icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 caractères" required></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmer</label>
                    <div class="input-wrap"><i class="fas fa-lock icon"></i>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter" required></div>
                </div>

                <div class="divider">Informations académiques</div>

                <div class="form-group">
                    <label class="form-label">Filière</label>
                    <div class="input-wrap"><i class="fas fa-book icon"></i>
                    <select name="filiere" class="form-control" required>
                        <option value="">Choisir...</option>
                        <?php $__currentLoopData = ['Informatique','Finance','Marketing','Droit','Gestion','Communication','Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($f); ?>" <?php echo e(old('filiere')===$f?'selected':''); ?>><?php echo e($f); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Niveau</label>
                    <div class="input-wrap"><i class="fas fa-graduation-cap icon"></i>
                    <select name="niveau" class="form-control" required>
                        <option value="">Choisir...</option>
                        <?php $__currentLoopData = ['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($n); ?>" <?php echo e(old('niveau')===$n?'selected':''); ?>><?php echo e($n); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></div>
                </div>
            </div>

            <button type="submit" class="btn-submit"><i class="fas fa-user-plus"></i> &nbsp;Créer mon compte</button>
        </form>

        <div class="footer-link">Déjà un compte ? <a href="<?php echo e(route('login')); ?>">Se connecter</a></div>
    </div>

    <a href="<?php echo e(route('home')); ?>" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
</div>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/auth/register.blade.php ENDPATH**/ ?>