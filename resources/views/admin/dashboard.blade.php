@extends('layouts.app')
@section('title','Tableau de bord')
@section('page-title','Tableau de bord')
@section('page-subtitle','Vue d\'ensemble de la plateforme Kairos Link')
@section('topbar-actions')
    <a href="{{ route('admin.offers.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvelle offre</a>
@endsection
@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,212,170,.12);color:var(--accent)"><i class="fas fa-users"></i></div>
        <div><div class="stat-value">{{ $stats['total_students'] }}</div><div class="stat-label">Étudiants inscrits</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(99,102,241,.12);color:#a78bfa"><i class="fas fa-briefcase"></i></div>
        <div><div class="stat-value">{{ $stats['total_offers'] }}</div><div class="stat-label">Offres actives</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.12);color:#fbbf24"><i class="fas fa-paper-plane"></i></div>
        <div><div class="stat-value">{{ $stats['total_applications'] }}</div><div class="stat-label">Candidatures reçues</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#34d399"><i class="fas fa-check-double"></i></div>
        <div><div class="stat-value">{{ $stats['accepted'] }}</div><div class="stat-label">Acceptées</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Offres récentes</span>
            <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Offre</th><th>Type</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($recentOffers as $o)
                <tr>
                    <td><div style="font-weight:600;font-size:.85rem">{{ $o->titre }}</div><div style="color:var(--muted);font-size:.74rem">{{ $o->entreprise }}</div></td>
                    <td><span class="badge badge-{{ $o->type_badge_color }}">{{ $o->type_label }}</span></td>
                    <td><span class="badge badge-{{ $o->statut==='active'?'green':'gray' }}">{{ ucfirst($o->statut) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune offre.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Candidatures récentes</span>
            <a href="{{ route('admin.applications') }}" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Étudiant</th><th>Offre</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($recentApplications as $app)
                <tr>
                    <td style="font-weight:600;font-size:.85rem">{{ $app->user->name }}</td>
                    <td style="color:var(--muted);font-size:.8rem">{{ Str::limit($app->offer->titre,24) }}</td>
                    <td><span class="badge badge-{{ $app->statut_color }}">{{ $app->statut_label }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune candidature.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
