<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kairos Link — Connecter les étudiants aux opportunités</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg:#0a0e1a; --navy:#111827; --card:#161d2e; --border:#1e2d42; --accent:#00d4aa; --indigo:#6366f1; --text:#e2e8f0; --muted:#64748b; }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); overflow-x: hidden; }
        h1,h2,h3,h4 { font-family: 'Syne', sans-serif; }

        /* NAV */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 4rem;
            background: rgba(10,14,26,.88); backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(30,45,66,.6);
        }
        .nav-logo { font-family:'Syne',sans-serif; font-size:1.3rem; font-weight:800; background:linear-gradient(135deg,var(--accent),var(--indigo)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .nav-links { display:flex; align-items:center; gap:1.5rem; }
        .nav-links a { color:var(--muted); font-size:.88rem; transition:color .2s; }
        .nav-links a:hover { color:var(--text); }
        .btn-nav { padding:.48rem 1.1rem; border-radius:.5rem; font-size:.85rem; font-weight:600; }
        .btn-outline { border:1px solid var(--border); color:var(--text); }
        .btn-outline:hover { border-color:var(--accent); color:var(--accent); }
        .btn-filled { background:linear-gradient(135deg,var(--accent),#00b894); color:#0a0e1a; }
        .btn-filled:hover { opacity:.88; box-shadow:0 4px 18px rgba(0,212,170,.3); }

        /* HERO */
        .hero {
            min-height:100vh; display:flex; align-items:center; justify-content:center;
            text-align:center; padding:7rem 2rem 5rem;
            position:relative; overflow:hidden;
        }
        .hero-glow {
            position:absolute; inset:0; pointer-events:none;
            background:
                radial-gradient(ellipse 70% 50% at 50% -10%, rgba(0,212,170,.09) 0%, transparent 65%),
                radial-gradient(ellipse 50% 40% at 80% 90%, rgba(99,102,241,.07) 0%, transparent 60%);
        }
        .hero-grid {
            position:absolute; inset:0;
            background-image: linear-gradient(rgba(30,45,66,.25) 1px,transparent 1px), linear-gradient(90deg,rgba(30,45,66,.25) 1px,transparent 1px);
            background-size:55px 55px;
            mask-image:radial-gradient(ellipse 85% 65% at 50% 50%, black 40%, transparent 100%);
        }
        .hero-inner { position:relative; max-width:820px; }
        .hero-badge {
            display:inline-flex; align-items:center; gap:.45rem;
            padding:.35rem .9rem; border-radius:999px;
            background:rgba(0,212,170,.1); border:1px solid rgba(0,212,170,.22);
            color:var(--accent); font-size:.76rem; font-weight:700;
            margin-bottom:1.75rem; letter-spacing:.03em;
            animation: fadeUp .6s ease both;
        }
        .pulse { width:7px; height:7px; border-radius:50%; background:var(--accent); animation:pulse 2s infinite; }
        .hero h1 { font-size:clamp(2.4rem,6vw,4.2rem); font-weight:800; line-height:1.1; margin-bottom:1.4rem; animation:fadeUp .7s .1s ease both; }
        .grad { background:linear-gradient(135deg,var(--accent),var(--indigo)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .hero p { font-size:1.1rem; color:var(--muted); max-width:560px; margin:0 auto 2.2rem; line-height:1.75; animation:fadeUp .7s .2s ease both; }
        .hero-cta { display:flex; gap:.9rem; justify-content:center; flex-wrap:wrap; animation:fadeUp .7s .3s ease both; }
        .btn-hero { padding:.8rem 1.9rem; border-radius:.7rem; font-family:'Syne',sans-serif; font-size:.95rem; font-weight:700; text-decoration:none; transition:all .2s; display:inline-flex; align-items:center; gap:.5rem; }
        .btn-hero-p { background:linear-gradient(135deg,var(--accent),#00b894); color:#0a0e1a; box-shadow:0 4px 18px rgba(0,212,170,.28); }
        .btn-hero-p:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(0,212,170,.38); }
        .btn-hero-g { border:1px solid var(--border); color:var(--text); background:rgba(255,255,255,.04); }
        .btn-hero-g:hover { border-color:var(--accent); color:var(--accent); }

        /* STATS */
        .stats-band { display:flex; justify-content:center; flex-wrap:wrap; gap:3rem; padding:2.5rem 2rem; background:var(--navy); border-top:1px solid var(--border); border-bottom:1px solid var(--border); }
        .stat-item { text-align:center; }
        .stat-num { font-family:'Syne',sans-serif; font-size:2.1rem; font-weight:800; background:linear-gradient(135deg,var(--accent),var(--indigo)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .stat-lbl { font-size:.78rem; color:var(--muted); margin-top:.2rem; }

        /* SECTIONS */
        .section { max-width:1160px; margin:0 auto; padding:5.5rem 2rem; }
        .section-tag { font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:var(--accent); margin-bottom:.6rem; }
        .section-title { font-size:clamp(1.7rem,4vw,2.6rem); font-weight:800; margin-bottom:.9rem; }
        .section-desc { color:var(--muted); font-size:1rem; max-width:480px; line-height:1.7; }

        /* FEATURES */
        .features-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(270px,1fr)); gap:1.1rem; margin-top:2.75rem; }
        .feat-card { background:var(--card); border:1px solid var(--border); border-radius:1.1rem; padding:1.5rem; transition:all .22s; }
        .feat-card:hover { border-color:var(--accent); transform:translateY(-4px); box-shadow:0 10px 36px rgba(0,212,170,.08); }
        .feat-icon { width:48px; height:48px; border-radius:.85rem; display:flex; align-items:center; justify-content:center; font-size:1.25rem; margin-bottom:1.1rem; }
        .feat-card h3 { font-size:.95rem; font-weight:700; margin-bottom:.4rem; }
        .feat-card p  { font-size:.82rem; color:var(--muted); line-height:1.65; }

        /* STEPS */
        .steps-bg { background:var(--navy); }
        .steps { display:flex; gap:1.5rem; margin-top:2.75rem; flex-wrap:wrap; }
        .step { flex:1; min-width:180px; text-align:center; }
        .step-num { width:50px; height:50px; border-radius:50%; background:linear-gradient(135deg,var(--accent),var(--indigo)); display:flex; align-items:center; justify-content:center; font-family:'Syne',sans-serif; font-weight:800; font-size:1.05rem; color:#0a0e1a; margin:0 auto .85rem; }
        .step h4 { font-size:.92rem; font-weight:700; margin-bottom:.4rem; }
        .step p  { font-size:.8rem; color:var(--muted); line-height:1.6; }

        /* ROLES */
        .roles-grid { display:grid; grid-template-columns:1fr 1fr; gap:1.75rem; margin-top:2.75rem; }
        .role-card { background:var(--card); border:1px solid var(--border); border-radius:1.2rem; padding:1.75rem; position:relative; overflow:hidden; }
        .role-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
        .role-card.admin::before   { background:linear-gradient(90deg,var(--indigo),var(--accent)); }
        .role-card.student::before { background:linear-gradient(90deg,var(--accent),var(--indigo)); }
        .role-tag { display:inline-flex; align-items:center; gap:.4rem; padding:.28rem .75rem; border-radius:999px; font-size:.72rem; font-weight:700; margin-bottom:1.1rem; }
        .role-tag.admin   { background:rgba(99,102,241,.14); color:#a78bfa; }
        .role-tag.student { background:rgba(0,212,170,.14);  color:var(--accent); }
        .role-card h3 { font-size:1.1rem; font-weight:800; margin-bottom:.9rem; }
        .role-feats { list-style:none; display:flex; flex-direction:column; gap:.55rem; }
        .role-feats li { display:flex; align-items:center; gap:.65rem; font-size:.85rem; color:var(--muted); }
        .role-feats li i { color:var(--accent); width:15px; flex-shrink:0; }

        /* CTA */
        .cta-section { text-align:center; padding:6rem 2rem; background:radial-gradient(ellipse 60% 60% at 50% 50%, rgba(0,212,170,.06) 0%, transparent 70%); }
        .cta-section h2 { font-size:clamp(1.8rem,5vw,2.8rem); font-weight:800; margin-bottom:.9rem; }
        .cta-section p  { color:var(--muted); font-size:.95rem; margin-bottom:2rem; }

        /* FOOTER */
        footer { text-align:center; padding:1.75rem 2rem; border-top:1px solid var(--border); color:var(--muted); font-size:.78rem; }

        /* ANIMATIONS */
        @keyframes fadeUp  { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:none; } }
        @keyframes pulse   { 0%,100% { opacity:1; } 50% { opacity:.4; } }

        @media (max-width:768px) {
            nav { padding:1rem 1.25rem; }
            .nav-links .btn-nav:first-child { display:none; }
            .roles-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-logo">⚡ Kairos Link</div>
    <div class="nav-links">
        <a href="#fonctionnement">Fonctionnement</a>
        <a href="#roles">Rôles</a>
        <a href="<?php echo e(route('login')); ?>"    class="btn-nav btn-outline">Connexion</a>
        <a href="<?php echo e(route('register')); ?>" class="btn-nav btn-filled">Commencer</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-glow"></div>
    <div class="hero-grid"></div>
    <div class="hero-inner">
        <div class="hero-badge"><span class="pulse"></span> Module intégré à l'ERP Kairos</div>
        <h1>Connecter les <span class="grad">étudiants</span><br>aux opportunités</h1>
        <p>Kairos Link est le pont intelligent entre l'Université et le monde professionnel. Profil enrichi, matching automatique, candidature en un clic.</p>
        <div class="hero-cta">
            <a href="<?php echo e(route('register')); ?>" class="btn-hero btn-hero-p"><i class="fas fa-rocket"></i> Créer mon profil</a>
            <a href="<?php echo e(route('login')); ?>"    class="btn-hero btn-hero-g"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
        </div>
    </div>
</section>

<!-- STATS -->
<div class="stats-band">
    <div class="stat-item"><div class="stat-num">500+</div><div class="stat-lbl">Étudiants inscrits</div></div>
    <div class="stat-item"><div class="stat-num">120+</div><div class="stat-lbl">Offres publiées</div></div>
    <div class="stat-item"><div class="stat-num">85%</div><div class="stat-lbl">Taux d'insertion</div></div>
    <div class="stat-item"><div class="stat-num">50+</div><div class="stat-lbl">Entreprises partenaires</div></div>
</div>

<!-- FEATURES -->
<section class="section" id="fonctionnement">
    <div class="section-tag">Fonctionnalités</div>
    <div class="section-title">Tout ce dont vous avez besoin</div>
    <div class="section-desc">Une plateforme complète qui automatise la mise en relation entre compétences et opportunités.</div>
    <div class="features-grid">
        <div class="feat-card"><div class="feat-icon" style="background:rgba(0,212,170,.1);color:var(--accent)"><i class="fas fa-user-tie"></i></div><h3>CV Dynamique</h3><p>Profil enrichi avec compétences, projets et score d'attractivité calculé automatiquement.</p></div>
        <div class="feat-card"><div class="feat-icon" style="background:rgba(99,102,241,.1);color:#a78bfa"><i class="fas fa-bullseye"></i></div><h3>Matching Intelligent</h3><p>Algorithme qui associe chaque étudiant aux offres correspondant le mieux à son profil.</p></div>
        <div class="feat-card"><div class="feat-icon" style="background:rgba(245,158,11,.1);color:#fbbf24"><i class="fas fa-filter"></i></div><h3>Ciblage par filière</h3><p>Les offres sont filtrées par filière et niveau pour n'afficher que ce qui vous correspond.</p></div>
        <div class="feat-card"><div class="feat-icon" style="background:rgba(16,185,129,.1);color:#34d399"><i class="fas fa-mouse-pointer"></i></div><h3>Candidature en 1 clic</h3><p>Postulez instantanément sans ressaisir vos informations. Votre profil suffit.</p></div>
        <div class="feat-card"><div class="feat-icon" style="background:rgba(239,68,68,.1);color:#f87171"><i class="fas fa-bell"></i></div><h3>Suivi en temps réel</h3><p>Consultez l'avancement de chaque candidature avec un statut mis à jour par les recruteurs.</p></div>
        <div class="feat-card"><div class="feat-icon" style="background:rgba(59,130,246,.1);color:#60a5fa"><i class="fas fa-chart-line"></i></div><h3>Tableau de bord analytique</h3><p>Statistiques complètes pour l'administration : taux d'insertion, top profils, offres par type.</p></div>
    </div>
</section>

<!-- HOW IT WORKS -->
<div class="steps-bg">
<section class="section">
    <div class="section-tag">Processus</div>
    <div class="section-title">Comment ça fonctionne ?</div>
    <div class="steps">
        <div class="step"><div class="step-num">1</div><h4>Créez votre profil</h4><p>Renseignez vos compétences, projets et ambitions professionnelles pour être visible.</p></div>
        <div class="step"><div class="step-num">2</div><h4>Découvrez les offres</h4><p>Les offres s'affichent avec un score de correspondance personnalisé selon votre profil.</p></div>
        <div class="step"><div class="step-num">3</div><h4>Postulez en 1 clic</h4><p>Envoyez votre candidature directement avec votre lettre de motivation.</p></div>
        <div class="step"><div class="step-num">4</div><h4>Suivez vos résultats</h4><p>Consultez en temps réel le statut de chaque candidature envoyée.</p></div>
    </div>
</section>
</div>

<!-- ROLES -->
<section class="section" id="roles">
    <div class="section-tag">Rôles</div>
    <div class="section-title">Deux espaces dédiés</div>
    <div class="roles-grid">
        <div class="role-card admin">
            <div class="role-tag admin"><i class="fas fa-shield-alt"></i> Administration</div>
            <h3>Espace Administrateur</h3>
            <ul class="role-feats">
                <li><i class="fas fa-check"></i> Publier et gérer les offres</li>
                <li><i class="fas fa-check"></i> Cibler par filière et niveau</li>
                <li><i class="fas fa-check"></i> Consulter tous les profils étudiants</li>
                <li><i class="fas fa-check"></i> Traiter les candidatures reçues</li>
                <li><i class="fas fa-check"></i> Analytiques et rapports détaillés</li>
            </ul>
        </div>
        <div class="role-card student">
            <div class="role-tag student"><i class="fas fa-graduation-cap"></i> Étudiant</div>
            <h3>Espace Étudiant</h3>
            <ul class="role-feats">
                <li><i class="fas fa-check"></i> Profil enrichi & CV dynamique</li>
                <li><i class="fas fa-check"></i> Offres recommandées par IA</li>
                <li><i class="fas fa-check"></i> Score d'attractivité du profil</li>
                <li><i class="fas fa-check"></i> Candidature en un clic</li>
                <li><i class="fas fa-check"></i> Suivi détaillé des candidatures</li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<div class="cta-section">
    <h2>Prêt à saisir votre <span class="grad">Kairos</span> ?</h2>
    <p>Inscrivez-vous gratuitement et accédez aux meilleures opportunités professionnelles dès aujourd'hui.</p>
    <a href="<?php echo e(route('register')); ?>" class="btn-hero btn-hero-p" style="display:inline-flex"><i class="fas fa-rocket"></i> Commencer maintenant</a>
</div>

<footer>© <?php echo e(date('Y')); ?> <strong style="background:linear-gradient(135deg,var(--accent),var(--indigo));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Kairos Link</strong> — Module ERP Kairos · Tous droits réservés</footer>

</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/landing.blade.php ENDPATH**/ ?>