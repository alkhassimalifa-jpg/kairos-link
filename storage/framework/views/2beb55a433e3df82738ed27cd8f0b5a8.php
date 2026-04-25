<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Kairos Link</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#0a0e1a;--card:#161d2e;--border:#1e2d42;--accent:#00d4aa;--indigo:#6366f1;--text:#e2e8f0;--muted:#64748b;--danger:#ef4444}
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background-image:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(0,212,170,.07) 0%,transparent 65%)}
        h2{font-family:'Syne',sans-serif}
        .wrap{width:100%;max-width:410px}
        .brand{text-align:center;margin-bottom:1.75rem}
        .brand-name{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;background:linear-gradient(135deg,var(--accent),var(--indigo));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .brand-sub{color:var(--muted);font-size:.82rem;margin-top:.2rem}
        .card{background:var(--card);border:1px solid var(--border);border-radius:1.1rem;padding:1.85rem}
        .card h2{font-size:1.35rem;margin-bottom:.3rem}
        .sub{color:var(--muted);font-size:.85rem;margin-bottom:1.6rem}
        .form-group{margin-bottom:1rem}
        .form-label{display:block;font-size:.78rem;font-weight:600;color:var(--muted);margin-bottom:.38rem}
        .input-wrap{position:relative}
        .icon{position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.82rem}
        .form-control{width:100%;padding:.68rem .9rem .68rem 2.4rem;background:var(--bg);border:1px solid var(--border);border-radius:.55rem;color:var(--text);font-size:.875rem;font-family:'DM Sans',sans-serif;transition:border-color .15s,box-shadow .15s}
        .form-control:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(0,212,170,.12)}
        .remember-row{display:flex;align-items:center;justify-content:space-between;font-size:.8rem;margin-bottom:1.4rem}
        .check-label{display:flex;align-items:center;gap:.45rem;color:var(--muted);cursor:pointer}
        .check-label input{accent-color:var(--accent)}
        .btn-submit{width:100%;padding:.8rem;border:none;border-radius:.6rem;background:linear-gradient(135deg,var(--accent),#00b894);color:#0a0e1a;font-family:'Syne',sans-serif;font-size:.95rem;font-weight:800;cursor:pointer;transition:all .15s}
        .btn-submit:hover{opacity:.88;box-shadow:0 4px 18px rgba(0,212,170,.3);transform:translateY(-1px)}
        .footer-link{text-align:center;margin-top:1.1rem;font-size:.83rem;color:var(--muted)}
        .footer-link a{color:var(--accent);font-weight:600}
        .alert-err{padding:.7rem 1rem;border-radius:.55rem;margin-bottom:1.2rem;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);color:#f87171;font-size:.83rem;display:flex;align-items:center;gap:.5rem}
        .demo-box{margin-top:1.4rem;padding:.85rem;border-radius:.7rem;background:rgba(0,212,170,.04);border:1px solid rgba(0,212,170,.13)}
        .demo-title{font-size:.72rem;font-weight:700;color:var(--muted);margin-bottom:.45rem;letter-spacing:.04em;text-transform:uppercase}
        .demo-row{display:flex;justify-content:space-between;align-items:center;font-size:.76rem;color:var(--muted);margin-bottom:.25rem}
        code{color:var(--accent);background:rgba(0,212,170,.08);padding:.1rem .35rem;border-radius:.25rem;font-size:.74rem}
        .back-link{display:block;text-align:center;margin-top:1.2rem;font-size:.78rem;color:var(--muted)}
        .back-link:hover{color:var(--text)}
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <div class="brand-name">⚡ Kairos Link</div>
        <div class="brand-sub">Plateforme des opportunités professionnelles</div>
    </div>

    <div class="card">
        <h2>Connexion</h2>
        <p class="sub">Accédez à votre espace personnel</p>

        <?php if($errors->any()): ?>
            <div class="alert-err"><i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Adresse e-mail</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="vous@exemple.com" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <div class="input-wrap">
                    <i class="fas fa-lock icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <div class="remember-row">
                <label class="check-label"><input type="checkbox" name="remember"> Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-sign-in-alt"></i> &nbsp;Se connecter</button>
        </form>

        <div class="footer-link">Pas encore de compte ? <a href="<?php echo e(route('register')); ?>">S'inscrire</a></div>

        <div class="demo-box">
            <div class="demo-title">🔑 Comptes de démonstration</div>
            <div class="demo-row"><span>Admin</span><span><code>admin@kairos.com</code> / <code>password</code></span></div>
            <div class="demo-row"><span>Étudiant</span><span><code>amina@etudiant.com</code> / <code>password</code></span></div>
        </div>
    </div>

    <a href="<?php echo e(route('home')); ?>" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
</div>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/auth/login.blade.php ENDPATH**/ ?>