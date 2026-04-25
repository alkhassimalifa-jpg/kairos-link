<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Kairos Link</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ── Reset & variables ───────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0a0e1a;
            --navy:     #111827;
            --card:     #161d2e;
            --border:   #1e2d42;
            --accent:   #00d4aa;
            --indigo:   #6366f1;
            --text:     #e2e8f0;
            --muted:    #64748b;
            --success:  #10b981;
            --warning:  #f59e0b;
            --danger:   #ef4444;
            --sidebar-w: 240px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
        }

        h1, h2, h3, h4, h5, h6 { font-family: 'Syne', sans-serif; }

        a { text-decoration: none; color: inherit; }

        /* ── Sidebar ─────────────────────────────────────────────────────────── */
        .sidebar {
            position: fixed; inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--navy);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 200;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.2rem;
            background: linear-gradient(135deg, var(--accent), var(--indigo));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-sub { font-size: .68rem; color: var(--muted); margin-top: 2px; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: .75rem 0; }

        .nav-group-label {
            font-size: .62rem; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; color: var(--muted);
            padding: .6rem 1.25rem .3rem;
        }

        .nav-item {
            display: flex; align-items: center; gap: .65rem;
            padding: .6rem 1.25rem;
            color: var(--muted); font-size: .85rem; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .15s ease;
            cursor: pointer;
        }

        .nav-item:hover { color: var(--text); background: rgba(255,255,255,.04); }

        .nav-item.active {
            color: var(--accent);
            border-left-color: var(--accent);
            background: rgba(0,212,170,.06);
            font-weight: 600;
        }

        .nav-item i { width: 17px; text-align: center; font-size: .85rem; flex-shrink: 0; }

        .sidebar-footer {
            border-top: 1px solid var(--border);
            padding: 1rem 1.25rem;
            flex-shrink: 0;
        }

        .user-card { display: flex; align-items: center; gap: .65rem; margin-bottom: .75rem; }

        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--indigo));
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: .8rem;
            color: #0a0e1a; flex-shrink: 0;
        }

        .user-name  { font-size: .82rem; font-weight: 600; color: var(--text); }
        .user-role  { font-size: .7rem; color: var(--muted); }

        .btn-logout {
            display: flex; align-items: center; gap: .45rem;
            width: 100%; padding: .45rem .75rem;
            background: rgba(239,68,68,.08); color: var(--danger);
            border: 1px solid rgba(239,68,68,.2); border-radius: .5rem;
            font-size: .78rem; font-weight: 600; cursor: pointer;
            transition: background .15s;
        }

        .btn-logout:hover { background: rgba(239,68,68,.18); }

        /* ── Main layout ─────────────────────────────────────────────────────── */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            position: sticky; top: 0; z-index: 100;
            background: rgba(10,14,26,.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            padding: .9rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
        }

        .topbar-title  { font-size: 1rem; font-weight: 700; }
        .topbar-sub    { font-size: .75rem; color: var(--muted); margin-top: 1px; }

        .content { padding: 1.75rem; flex: 1; }

        /* ── Components ──────────────────────────────────────────────────────── */

        /* Alerts */
        .alert {
            display: flex; align-items: center; gap: .65rem;
            padding: .8rem 1.1rem; border-radius: .65rem;
            font-size: .85rem; font-weight: 500;
            margin-bottom: 1.25rem;
        }
        .alert-success { background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.25); color: #34d399; }
        .alert-error   { background: rgba(239,68,68,.1);  border: 1px solid rgba(239,68,68,.25);  color: #f87171; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: .55rem; border: none;
            font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 600;
            cursor: pointer; text-decoration: none; transition: all .15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #00b894);
            color: #0a0e1a;
        }
        .btn-primary:hover { opacity: .88; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,212,170,.28); }
        .btn-secondary { background: var(--border); color: var(--text); }
        .btn-secondary:hover { background: rgba(255,255,255,.1); }
        .btn-danger { background: rgba(239,68,68,.12); color: var(--danger); border: 1px solid rgba(239,68,68,.25); }
        .btn-danger:hover { background: rgba(239,68,68,.22); }
        .btn-sm { padding: .38rem .75rem; font-size: .78rem; }

        /* Cards */
        .card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: .9rem; padding: 1.25rem;
        }
        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding-bottom: 1rem; margin-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title { font-size: .95rem; font-weight: 700; }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .stat-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: .9rem; padding: 1.1rem;
            display: flex; align-items: center; gap: .9rem;
            transition: border-color .2s, transform .2s;
        }
        .stat-card:hover { border-color: var(--accent); transform: translateY(-2px); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: .65rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 1.65rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: .75rem; color: var(--muted); margin-top: .2rem; }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center; gap: .25rem;
            padding: .18rem .55rem; border-radius: 999px;
            font-size: .7rem; font-weight: 700; letter-spacing: .02em;
            white-space: nowrap;
        }
        .badge-blue   { background: rgba(59,130,246,.14); color: #60a5fa; }
        .badge-green  { background: rgba(16,185,129,.14); color: #34d399; }
        .badge-purple { background: rgba(139,92,246,.14); color: #a78bfa; }
        .badge-orange { background: rgba(249,115,22,.14); color: #fb923c; }
        .badge-yellow { background: rgba(245,158,11,.14); color: #fbbf24; }
        .badge-red    { background: rgba(239,68,68,.14);  color: #f87171; }
        .badge-gray   { background: rgba(100,116,139,.14);color: #94a3b8; }
        .badge-accent { background: rgba(0,212,170,.14);  color: var(--accent); }
        .badge-indigo { background: rgba(99,102,241,.14); color: #818cf8; }

        /* Tables */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        thead th {
            text-align: left; padding: .6rem .9rem;
            font-size: .67rem; font-weight: 700; letter-spacing: .07em;
            text-transform: uppercase; color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: .8rem .9rem;
            border-bottom: 1px solid rgba(30,45,66,.6);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: rgba(255,255,255,.02); }

        /* Forms */
        .form-grid   { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group  { margin-bottom: 1.1rem; }
        .form-label  {
            display: block; font-size: .78rem; font-weight: 600;
            color: var(--muted); margin-bottom: .38rem; letter-spacing: .02em;
        }
        .form-control {
            width: 100%; padding: .65rem .9rem;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: .55rem; color: var(--text);
            font-size: .85rem; font-family: 'DM Sans', sans-serif;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,212,170,.12);
        }
        select.form-control option { background: var(--navy); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-hint { font-size: .72rem; color: var(--muted); margin-top: .3rem; }
        .span-2 { grid-column: 1 / -1; }

        /* Match bar */
        .match-bar  { height: 4px; border-radius: 2px; background: var(--border); overflow: hidden; }
        .match-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, var(--indigo), var(--accent)); }

        /* Offer cards */
        .offers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px,1fr)); gap: 1rem; }
        .offer-card {
            display: block; background: var(--card); border: 1px solid var(--border);
            border-radius: .9rem; padding: 1.1rem;
            transition: border-color .2s, transform .2s, box-shadow .2s;
        }
        .offer-card:hover {
            border-color: var(--accent); transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0,212,170,.1);
        }

        /* Pagination */
        .pagination { display: flex; flex-wrap: wrap; gap: .35rem; justify-content: center; margin-top: 1.25rem; }
        .pagination span, .pagination a {
            padding: .35rem .7rem; border-radius: .4rem; font-size: .78rem; font-weight: 600;
            border: 1px solid var(--border); color: var(--muted); cursor: pointer;
        }
        .pagination .active span { background: var(--accent); color: #0a0e1a; border-color: var(--accent); }
        .pagination a:hover { border-color: var(--accent); color: var(--accent); }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 9px; }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>


<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">⚡ Kairos Link</div>
        <div class="brand-sub">Plateforme des opportunités</div>
    </div>

    <nav class="sidebar-nav">
        <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->isAdmin()): ?>
            <div class="nav-group-label">Administration</div>
            <a href="<?php echo e(route('admin.dashboard')); ?>"   class="nav-item <?php echo e(request()->routeIs('admin.dashboard')  ? 'active' : ''); ?>"><i class="fas fa-chart-pie"></i> Tableau de bord</a>
            <a href="<?php echo e(route('admin.offers.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.offers*')    ? 'active' : ''); ?>"><i class="fas fa-briefcase"></i> Offres</a>
            <a href="<?php echo e(route('admin.students')); ?>"    class="nav-item <?php echo e(request()->routeIs('admin.students*')  ? 'active' : ''); ?>"><i class="fas fa-users"></i> Étudiants</a>
            <a href="<?php echo e(route('admin.applications')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.applications')? 'active' : ''); ?>"><i class="fas fa-file-alt"></i> Candidatures</a>
            <a href="<?php echo e(route('admin.analytics')); ?>"   class="nav-item <?php echo e(request()->routeIs('admin.analytics')  ? 'active' : ''); ?>"><i class="fas fa-chart-bar"></i> Analytiques</a>
        <?php else: ?>
            <div class="nav-group-label">Espace Étudiant</div>
            <a href="<?php echo e(route('student.dashboard')); ?>"   class="nav-item <?php echo e(request()->routeIs('student.dashboard')   ? 'active' : ''); ?>"><i class="fas fa-home"></i> Tableau de bord</a>
            <a href="<?php echo e(route('student.offers')); ?>"      class="nav-item <?php echo e(request()->routeIs('student.offers*')     ? 'active' : ''); ?>"><i class="fas fa-search"></i> Offres</a>
            <a href="<?php echo e(route('student.applications')); ?>" class="nav-item <?php echo e(request()->routeIs('student.applications')? 'active' : ''); ?>"><i class="fas fa-paper-plane"></i> Candidatures</a>
            <a href="<?php echo e(route('student.profile')); ?>"     class="nav-item <?php echo e(request()->routeIs('student.profile')     ? 'active' : ''); ?>"><i class="fas fa-user"></i> Mon profil</a>
        <?php endif; ?>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <?php if(auth()->guard()->check()): ?>
        <div class="user-card">
            <div class="user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
            <div>
                <div class="user-name"><?php echo e(Str::limit(auth()->user()->name, 20)); ?></div>
                <div class="user-role"><?php echo e(auth()->user()->isAdmin() ? 'Administrateur' : 'Étudiant'); ?></div>
            </div>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
        </form>
        <?php endif; ?>
    </div>
</aside>


<div class="main">
    <header class="topbar">
        <div>
            <div class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
            <div class="topbar-sub"><?php echo $__env->yieldContent('page-subtitle', ''); ?></div>
        </div>
        <div><?php echo $__env->yieldContent('topbar-actions'); ?></div>
    </header>

    <main class="content">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\kairos-link\resources\views/layouts/app.blade.php ENDPATH**/ ?>