@extends('layouts.app')
@section('title','Offres disponibles')
@section('page-title','Offres disponibles')
@section('page-subtitle','Trouvez votre prochaine opportunité professionnelle')

@section('content')
{{-- Filters --}}
<div class="card" style="margin-bottom:1.1rem">
    <form method="GET" action="{{ route('student.offers') }}" style="display:flex;gap:.85rem;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
            <label class="form-label">Recherche</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Titre, entreprise, ville...">
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Type</label>
            <select name="type" class="form-control">
                <option value="">Tous</option>
                @foreach(['stage'=>'Stage','emploi'=>'Emploi','alternance'=>'Alternance','freelance'=>'Freelance'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('type')===$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:.4rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrer</button>
            @if(request('search') || request('type'))
                <a href="{{ route('student.offers') }}" class="btn btn-secondary">×</a>
            @endif
        </div>
    </form>
</div>

<div style="color:var(--muted);font-size:.8rem;margin-bottom:.9rem">
    <strong style="color:var(--text)">{{ $offers->count() }}</strong> offre(s)
    @if(auth()->user()->profile)
        · <span style="color:var(--accent)">classées par correspondance avec votre profil</span>
    @endif
</div>

<div class="offers-grid">
    @forelse($offers as $offer)
    <a href="{{ route('student.offers.show', $offer) }}" class="offer-card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:.65rem;margin-bottom:.7rem">
            <div style="flex:1">
                <div style="display:flex;gap:.3rem;flex-wrap:wrap;margin-bottom:.45rem">
                    <span class="badge badge-{{ $offer->type_badge_color }}">{{ $offer->type_label }}</span>
                    @if(isset($offer->match_score) && $offer->match_score >= 70)
                        <span class="badge badge-accent"><i class="fas fa-bolt" style="font-size:.58rem"></i> Recommandé</span>
                    @endif
                    @if(in_array($offer->id, $appliedIds))
                        <span class="badge badge-green"><i class="fas fa-check" style="font-size:.58rem"></i> Postulé</span>
                    @endif
                </div>
                <div style="font-weight:800;font-size:.9rem;margin-bottom:.15rem">{{ $offer->titre }}</div>
                <div style="color:var(--muted);font-size:.78rem">{{ $offer->entreprise }}</div>
            </div>
            @if(isset($offer->match_score))
            <div style="text-align:center;flex-shrink:0">
                <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;
                    color:{{ $offer->match_score>=70?'var(--accent)':($offer->match_score>=40?'var(--warning)':'var(--muted)') }}">
                    {{ $offer->match_score }}%
                </div>
                <div style="font-size:.62rem;color:var(--muted)">Match</div>
            </div>
            @endif
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:.75rem;color:var(--muted);font-size:.76rem;margin-bottom:.65rem">
            <span><i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> {{ $offer->localisation }}</span>
            @if($offer->duree)<span><i class="fas fa-clock"></i> {{ $offer->duree }}</span>@endif
            @if($offer->remuneration)<span><i class="fas fa-coins" style="color:#34d399"></i> {{ $offer->remuneration }}</span>@endif
        </div>

        @if(!empty($offer->competences_requises))
        <div style="display:flex;gap:.28rem;flex-wrap:wrap;margin-bottom:.65rem">
            @foreach(array_slice($offer->competences_requises,0,4) as $sk)
                <span class="badge badge-gray" style="font-size:.67rem">{{ $sk }}</span>
            @endforeach
            @if(count($offer->competences_requises) > 4)
                <span class="badge badge-gray" style="font-size:.67rem">+{{ count($offer->competences_requises)-4 }}</span>
            @endif
        </div>
        @endif

        @if(isset($offer->match_score))
            <div class="match-bar"><div class="match-fill" style="width:{{ $offer->match_score }}%"></div></div>
        @endif

        @if($offer->date_limite)
        <div style="margin-top:.55rem;font-size:.71rem;color:var(--muted)">
            <i class="fas fa-calendar-alt"></i> Limite : {{ $offer->date_limite->format('d/m/Y') }}
        </div>
        @endif
    </a>
    @empty
    <div style="grid-column:1/-1;text-align:center;color:var(--muted);padding:3rem">
        <i class="fas fa-search" style="font-size:2.5rem;display:block;margin-bottom:.9rem;opacity:.35"></i>
        <div style="font-weight:700;margin-bottom:.4rem">Aucune offre trouvée</div>
        <div style="font-size:.85rem">Essayez de modifier vos filtres de recherche.</div>
    </div>
    @endforelse
</div>
@endsection
