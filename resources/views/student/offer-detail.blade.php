@extends('layouts.app')
@section('title', $offer->titre)
@section('page-title', $offer->titre)
@section('page-subtitle', $offer->entreprise . ' · ' . $offer->localisation)

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;align-items:start">

    {{-- LEFT --}}
    <div style="display:flex;flex-direction:column;gap:1.1rem">

        <div class="card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.1rem;flex-wrap:wrap">
                <div>
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.55rem">
                        <span class="badge badge-{{ $offer->type_badge_color }}">{{ $offer->type_label }}</span>
                        @if($matchScore >= 70)<span class="badge badge-accent"><i class="fas fa-bolt" style="font-size:.6rem"></i> Excellente correspondance</span>
                        @elseif($matchScore >= 40)<span class="badge badge-yellow">Bonne correspondance</span>
                        @endif
                    </div>
                    <h2 style="font-size:1.2rem;font-weight:800;margin-bottom:.25rem">{{ $offer->titre }}</h2>
                    <div style="color:var(--muted);font-size:.875rem">{{ $offer->entreprise }}</div>
                </div>
                <div style="background:var(--bg);border:1px solid var(--border);border-radius:.85rem;padding:.9rem 1.1rem;text-align:center;flex-shrink:0">
                    <div style="font-family:'Syne',sans-serif;font-size:1.75rem;font-weight:800;color:var(--accent)">{{ $matchScore }}%</div>
                    <div style="font-size:.68rem;color:var(--muted)">Correspondance</div>
                    <div class="match-bar" style="margin-top:.4rem;width:70px">
                        <div class="match-fill" style="width:{{ $matchScore }}%"></div>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:1rem;font-size:.82rem;color:var(--muted);padding:.85rem;background:var(--bg);border-radius:.65rem;border:1px solid var(--border)">
                <span><i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> {{ $offer->localisation }}</span>
                @if($offer->duree)<span><i class="fas fa-clock" style="color:var(--indigo)"></i> {{ $offer->duree }}</span>@endif
                @if($offer->remuneration)<span><i class="fas fa-coins" style="color:#34d399"></i> {{ $offer->remuneration }}</span>@endif
                @if($offer->date_limite)<span><i class="fas fa-calendar" style="color:var(--warning)"></i> Limite : {{ $offer->date_limite->format('d/m/Y') }}</span>@endif
                @if($offer->filiere_ciblee)<span><i class="fas fa-graduation-cap" style="color:#60a5fa"></i> {{ $offer->filiere_ciblee }}</span>@endif
                @if($offer->niveau_cible)<span><i class="fas fa-layer-group" style="color:#a78bfa"></i> {{ $offer->niveau_cible }}</span>@endif
            </div>
        </div>

        <div class="card">
            <div class="card-title" style="margin-bottom:.75rem">Description du poste</div>
            <p style="color:var(--muted);line-height:1.8;white-space:pre-wrap;font-size:.875rem">{{ $offer->description }}</p>
        </div>

        @if(!empty($offer->competences_requises))
        <div class="card">
            <div class="card-title" style="margin-bottom:.75rem">Compétences requises</div>
            <div style="display:flex;flex-wrap:wrap;gap:.45rem">
                @foreach($offer->competences_requises as $sk)
                    @php
                        $has = in_array(strtolower($sk), array_map('strtolower', auth()->user()->profile?->competences ?? []));
                    @endphp
                    <span class="badge {{ $has ? 'badge-accent' : 'badge-gray' }}" style="padding:.3rem .75rem;font-size:.78rem">
                        @if($has)<i class="fas fa-check" style="font-size:.65rem"></i> @endif{{ $sk }}
                    </span>
                @endforeach
            </div>
            <div style="margin-top:.65rem;font-size:.72rem;color:var(--muted)">
                <span style="color:var(--accent)">■</span> Compétence que vous avez &nbsp; <span style="color:var(--muted)">■</span> À acquérir
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT — Apply --}}
    <div class="card" style="position:sticky;top:72px">
        @if($hasApplied)
            <div style="text-align:center;padding:.75rem">
                <div style="width:52px;height:52px;border-radius:50%;background:rgba(16,185,129,.15);display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;font-size:1.3rem;color:#34d399">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div style="font-weight:800;margin-bottom:.3rem">Candidature envoyée !</div>
                <div style="color:var(--muted);font-size:.82rem;margin-bottom:1.1rem">Vous avez déjà postulé à cette offre.</div>
                <a href="{{ route('student.applications') }}" class="btn btn-secondary" style="width:100%;justify-content:center">
                    <i class="fas fa-eye"></i> Voir mes candidatures
                </a>
            </div>
        @else
            <div class="card-title" style="margin-bottom:1rem">Postuler à cette offre</div>
            <form action="{{ route('student.apply', $offer) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Lettre de motivation <span style="color:var(--muted)">(optionnel)</span></label>
                    <textarea name="lettre_motivation" class="form-control" style="min-height:150px"
                        placeholder="Expliquez pourquoi vous êtes le candidat idéal...">{{ old('lettre_motivation') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.8rem">
                    <i class="fas fa-paper-plane"></i> Envoyer ma candidature
                </button>
            </form>
            <div style="margin-top:.75rem;padding:.7rem;background:rgba(0,212,170,.04);border-radius:.55rem;font-size:.75rem;color:var(--muted);text-align:center;border:1px solid rgba(0,212,170,.1)">
                <i class="fas fa-info-circle" style="color:var(--accent)"></i>
                Votre profil Kairos Link sera transmis au recruteur.
            </div>
        @endif

        <div style="margin-top:.9rem;padding-top:.9rem;border-top:1px solid var(--border)">
            <a href="{{ route('student.offers') }}" class="btn btn-secondary" style="width:100%;justify-content:center;font-size:.82rem">
                <i class="fas fa-arrow-left"></i> Retour aux offres
            </a>
        </div>
    </div>

</div>
@endsection
