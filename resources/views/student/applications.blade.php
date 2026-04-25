@extends('layouts.app')
@section('title','Mes Candidatures')
@section('page-title','Mes Candidatures')
@section('page-subtitle','Suivez l\'avancement de toutes vos candidatures')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes mes candidatures ({{ $applications->total() }})</span>
        <a href="{{ route('student.offers') }}" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Explorer les offres</a>
    </div>

    @forelse($applications as $app)
    <div style="background:var(--bg);border-radius:.75rem;padding:1.1rem;margin-bottom:.75rem;border:1px solid var(--border)">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:.85rem">
            <div style="flex:1">
                <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:.4rem">
                    <span class="badge badge-{{ $app->offer->type_badge_color }}">{{ $app->offer->type_label }}</span>
                    <span class="badge badge-{{ $app->statut_color }}">{{ $app->statut_label }}</span>
                </div>
                <div style="font-weight:800;font-size:.95rem;margin-bottom:.2rem">{{ $app->offer->titre }}</div>
                <div style="color:var(--muted);font-size:.82rem">
                    {{ $app->offer->entreprise }} · <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> {{ $app->offer->localisation }}
                </div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:.72rem;color:var(--muted)">Postulé le</div>
                <div style="font-weight:700;font-size:.85rem">{{ $app->created_at->format('d/m/Y') }}</div>
                <div style="font-size:.7rem;color:var(--muted)">{{ $app->created_at->diffForHumans() }}</div>
            </div>
        </div>

        {{-- Status timeline --}}
        @php
            $steps = ['en_attente','vue','retenue','acceptee'];
            $curIdx = array_search($app->statut, $steps);
            $refused = $app->statut === 'refusee';
        @endphp

        @if($refused)
        <div style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--danger);background:rgba(239,68,68,.07);border-radius:.5rem;padding:.65rem .85rem;border:1px solid rgba(239,68,68,.18)">
            <i class="fas fa-times-circle"></i>
            Candidature non retenue
            @if($app->commentaire_admin) · <span style="color:var(--muted)">{{ $app->commentaire_admin }}</span> @endif
        </div>
        @else
        <div style="display:flex;align-items:center">
            @foreach(['En attente','Vue','Retenue','Acceptée'] as $i => $lbl)
            <div style="display:flex;align-items:center;flex:1">
                <div style="display:flex;flex-direction:column;align-items:center;gap:.22rem">
                    <div style="width:22px;height:22px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.6rem;
                        background:{{ $curIdx !== false && $i <= $curIdx ? 'var(--accent)' : 'var(--border)' }};
                        color:{{ $curIdx !== false && $i <= $curIdx ? '#0a0e1a' : 'var(--muted)' }}">
                        @if($curIdx !== false && $i < $curIdx)<i class="fas fa-check"></i>
                        @elseif($curIdx !== false && $i === $curIdx)●
                        @endif
                    </div>
                    <div style="font-size:.62rem;white-space:nowrap;
                        color:{{ $curIdx !== false && $i <= $curIdx ? 'var(--accent)' : 'var(--muted)' }}">
                        {{ $lbl }}
                    </div>
                </div>
                @if($i < 3)
                <div style="flex:1;height:2px;margin-bottom:1.1rem;
                    background:{{ $curIdx !== false && $i < $curIdx ? 'var(--accent)' : 'var(--border)' }}"></div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @if($app->lettre_motivation)
        <details style="margin-top:.75rem">
            <summary style="cursor:pointer;font-size:.76rem;color:var(--muted);font-weight:600;user-select:none">
                <i class="fas fa-envelope-open-text"></i> Voir ma lettre de motivation
            </summary>
            <div style="margin-top:.45rem;padding:.75rem;background:var(--card);border-radius:.5rem;font-size:.8rem;color:var(--muted);line-height:1.65;border:1px solid var(--border)">
                {{ $app->lettre_motivation }}
            </div>
        </details>
        @endif
    </div>
    @empty
    <div style="text-align:center;color:var(--muted);padding:3rem">
        <i class="fas fa-inbox" style="font-size:2.5rem;display:block;margin-bottom:1rem;opacity:.35"></i>
        <div style="font-weight:700;margin-bottom:.4rem;font-size:.95rem">Aucune candidature envoyée</div>
        <div style="font-size:.83rem;margin-bottom:1.25rem">Explorez les offres et postulez en un clic !</div>
        <a href="{{ route('student.offers') }}" class="btn btn-primary"><i class="fas fa-search"></i> Explorer les offres</a>
    </div>
    @endforelse

    @if($applications->count())
        <div class="pagination">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
