@extends('layouts.app')
@section('title', $student->name)
@section('page-title', $student->name)
@section('page-subtitle', 'Profil étudiant détaillé')

@section('content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;align-items:start">

    {{-- SIDEBAR --}}
    <div style="display:flex;flex-direction:column;gap:1rem;position:sticky;top:72px">
        <div class="card" style="text-align:center">
            <div style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--indigo));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#0a0e1a;margin:0 auto .9rem">
                {{ strtoupper(substr($student->name,0,2)) }}
            </div>
            <div style="font-weight:800;font-size:1rem">{{ $student->name }}</div>
            <div style="color:var(--muted);font-size:.78rem;margin:.2rem 0 .75rem">{{ $student->email }}</div>

            @if($student->profile)
            <div style="display:flex;gap:.35rem;flex-wrap:wrap;justify-content:center;margin-bottom:1.1rem">
                @if($student->profile->filiere)<span class="badge badge-blue">{{ $student->profile->filiere }}</span>@endif
                @if($student->profile->niveau)<span class="badge badge-purple">{{ $student->profile->niveau }}</span>@endif
            </div>
            {{-- Score ring --}}
            <svg width="90" height="90" viewBox="0 0 90 90" style="display:block;margin:0 auto .4rem">
                <circle cx="45" cy="45" r="38" fill="none" stroke="var(--border)" stroke-width="6"/>
                <circle cx="45" cy="45" r="38" fill="none" stroke="var(--accent)" stroke-width="6"
                    stroke-dasharray="{{ 2*3.14159*38 }}"
                    stroke-dashoffset="{{ 2*3.14159*38*(1 - $student->profile->score/100) }}"
                    stroke-linecap="round" transform="rotate(-90 45 45)"/>
                <text x="45" y="50" text-anchor="middle" fill="var(--accent)"
                      font-family="Syne,sans-serif" font-size="14" font-weight="800">
                    {{ number_format($student->profile->score,0) }}%
                </text>
            </svg>
            <div style="font-size:.72rem;color:var(--muted)">Score d'attractivité</div>
            @endif
        </div>

        @if($student->profile && ($student->profile->phone || $student->profile->linkedin || $student->profile->github || $student->profile->portfolio))
        <div class="card">
            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.65rem">Liens</div>
            <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.83rem">
                @if($student->profile->phone)
                    <div style="color:var(--muted)"><i class="fas fa-phone" style="width:17px;color:var(--accent)"></i> {{ $student->profile->phone }}</div>
                @endif
                @if($student->profile->linkedin)
                    <a href="{{ $student->profile->linkedin }}" target="_blank" style="color:var(--muted)"><i class="fab fa-linkedin" style="width:17px;color:#0A66C2"></i> LinkedIn</a>
                @endif
                @if($student->profile->github)
                    <a href="{{ $student->profile->github }}" target="_blank" style="color:var(--muted)"><i class="fab fa-github" style="width:17px"></i> GitHub</a>
                @endif
                @if($student->profile->portfolio)
                    <a href="{{ $student->profile->portfolio }}" target="_blank" style="color:var(--muted)"><i class="fas fa-globe" style="width:17px;color:var(--indigo)"></i> Portfolio</a>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- MAIN --}}
    <div style="display:flex;flex-direction:column;gap:1rem">
        @if($student->profile && $student->profile->bio)
        <div class="card">
            <div class="card-title" style="margin-bottom:.65rem">À propos</div>
            <p style="color:var(--muted);font-size:.875rem;line-height:1.75">{{ $student->profile->bio }}</p>
        </div>
        @endif

        @if($student->profile && !empty($student->profile->competences))
        <div class="card">
            <div class="card-title" style="margin-bottom:.65rem">Compétences</div>
            <div style="display:flex;flex-wrap:wrap;gap:.4rem">
                @foreach($student->profile->competences as $sk)
                    <span class="badge badge-accent" style="padding:.28rem .7rem;font-size:.78rem">{{ $sk }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @if($student->profile && !empty($student->profile->projets))
        <div class="card">
            <div class="card-title" style="margin-bottom:.65rem">Projets réalisés</div>
            <div style="display:flex;flex-direction:column;gap:.75rem">
                @foreach($student->profile->projets as $p)
                <div style="background:var(--bg);border-radius:.6rem;padding:.9rem;border:1px solid var(--border)">
                    <div style="font-weight:700;font-size:.88rem;margin-bottom:.3rem">{{ $p['titre'] ?? 'Projet' }}</div>
                    @if(!empty($p['description']))<p style="color:var(--muted);font-size:.8rem;margin-bottom:.5rem">{{ $p['description'] }}</p>@endif
                    @if(!empty($p['technologies']))
                        <div style="display:flex;gap:.3rem;flex-wrap:wrap">
                            @foreach((array)$p['technologies'] as $t)
                                <span class="badge badge-indigo" style="font-size:.68rem">{{ $t }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <span class="card-title">Candidatures ({{ $student->applications->count() }})</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Offre</th><th>Entreprise</th><th>Type</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    @forelse($student->applications as $app)
                    <tr>
                        <td style="font-weight:600;font-size:.85rem">{{ $app->offer->titre }}</td>
                        <td style="color:var(--muted);font-size:.8rem">{{ $app->offer->entreprise }}</td>
                        <td><span class="badge badge-{{ $app->offer->type_badge_color }}">{{ $app->offer->type_label }}</span></td>
                        <td><span class="badge badge-{{ $app->statut_color }}">{{ $app->statut_label }}</span></td>
                        <td style="color:var(--muted);font-size:.76rem">{{ $app->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune candidature.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
