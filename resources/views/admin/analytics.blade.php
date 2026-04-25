@extends('layouts.app')
@section('title','Analytiques')
@section('page-title','Analytiques')
@section('page-subtitle','Statistiques et indicateurs de la plateforme')

@section('content')
@php
$typeColors  = ['stage'=>'blue','emploi'=>'green','alternance'=>'purple','freelance'=>'orange'];
$statutCols  = ['en_attente'=>'yellow','vue'=>'blue','retenue'=>'purple','refusee'=>'red','acceptee'=>'green'];
$statutLabels= ['en_attente'=>'En attente','vue'=>'Vue','retenue'=>'Retenue','refusee'=>'Refusée','acceptee'=>'Acceptée'];
$totalApps   = $appsByStatut->sum('count');
$totalStu    = $byFiliere->sum('count');
@endphp

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem">

    {{-- Étudiants par filière --}}
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-graduation-cap" style="color:var(--accent)"></i> Étudiants par filière</span></div>
        @forelse($byFiliere as $row)
            @php $pct = $totalStu > 0 ? round($row->count / $totalStu * 100) : 0 @endphp
            <div style="margin-bottom:.85rem">
                <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:.3rem">
                    <span>{{ $row->filiere ?: 'Non renseigné' }}</span>
                    <span style="font-weight:700;color:var(--accent)">{{ $row->count }} <span style="color:var(--muted);font-weight:400">({{ $pct }}%)</span></span>
                </div>
                <div class="match-bar"><div class="match-fill" style="width:{{ $pct }}%"></div></div>
            </div>
        @empty
            <p style="color:var(--muted);font-size:.85rem">Aucune donnée.</p>
        @endforelse
    </div>

    {{-- Offres par type --}}
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-briefcase" style="color:var(--indigo)"></i> Offres par type</span></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
            @forelse($byType as $row)
            <div style="background:var(--bg);border-radius:.7rem;padding:1rem;text-align:center;border:1px solid var(--border)">
                <div style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:var(--accent)">{{ $row->count }}</div>
                <span class="badge badge-{{ $typeColors[$row->type] ?? 'gray' }}" style="margin-top:.3rem">{{ ucfirst($row->type) }}</span>
            </div>
            @empty
            <p style="color:var(--muted);font-size:.85rem;grid-column:1/-1">Aucune offre.</p>
            @endforelse
        </div>
    </div>

    {{-- Candidatures par statut --}}
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-paper-plane" style="color:var(--warning)"></i> Candidatures par statut</span></div>
        @forelse($appsByStatut as $row)
            @php $pct = $totalApps > 0 ? round($row->count / $totalApps * 100) : 0 @endphp
            <div style="margin-bottom:.85rem">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.3rem">
                    <span class="badge badge-{{ $statutCols[$row->statut] ?? 'gray' }}">{{ $statutLabels[$row->statut] ?? $row->statut }}</span>
                    <span style="font-size:.84rem;font-weight:700">{{ $row->count }} <span style="color:var(--muted);font-weight:400">({{ $pct }}%)</span></span>
                </div>
                <div class="match-bar"><div class="match-fill" style="width:{{ $pct }}%"></div></div>
            </div>
        @empty
            <p style="color:var(--muted);font-size:.85rem">Aucune candidature.</p>
        @endforelse
    </div>

    {{-- Top 5 étudiants --}}
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-trophy" style="color:var(--warning)"></i> Top 5 — Score attractivité</span></div>
        <div style="display:flex;flex-direction:column;gap:.75rem">
            @forelse($topStudents as $i => $profile)
            <div style="display:flex;align-items:center;gap:.85rem">
                <div style="width:30px;height:30px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:.78rem;font-weight:800;color:#0a0e1a;
                    background:{{ $i===0?'linear-gradient(135deg,#f5a623,#f7c169)':($i===1?'linear-gradient(135deg,#94a3b8,#cbd5e1)':($i===2?'linear-gradient(135deg,#cd7c2f,#e5a062)':'var(--border)')) }}">
                    {{ $i+1 }}
                </div>
                <div style="flex:1">
                    <div style="font-weight:700;font-size:.88rem">{{ $profile->user->name }}</div>
                    <div style="color:var(--muted);font-size:.74rem">{{ $profile->filiere }} · {{ $profile->niveau }}</div>
                </div>
                <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent);font-size:.95rem">
                    {{ number_format($profile->score,1) }}%
                </div>
            </div>
            @empty
            <p style="color:var(--muted);font-size:.85rem">Aucun étudiant.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
