@extends('layouts.app')
@section('title', $offer->titre)
@section('page-title', $offer->titre)
@section('page-subtitle', $offer->entreprise . ' · ' . $offer->localisation)
@section('topbar-actions')
    <a href="{{ route('admin.offers.edit', $offer) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i> Modifier</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;align-items:start">

    {{-- LEFT --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem">

        {{-- Info card --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Détails de l'offre</span>
                <span class="badge badge-{{ $offer->type_badge_color }}">{{ $offer->type_label }}</span>
            </div>

            <p style="color:var(--muted);line-height:1.8;font-size:.875rem;white-space:pre-wrap">{{ $offer->description }}</p>

            @if(!empty($offer->competences_requises))
            <div style="margin-top:1.1rem">
                <div style="font-size:.7rem;font-weight:700;color:var(--muted);letter-spacing:.07em;text-transform:uppercase;margin-bottom:.5rem">Compétences requises</div>
                <div style="display:flex;flex-wrap:wrap;gap:.35rem">
                    @foreach($offer->competences_requises as $sk)
                        <span class="badge badge-accent">{{ $sk }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.25rem">
                @foreach([['Durée',$offer->duree],['Rémunération',$offer->remuneration],['Filière cible',$offer->filiere_ciblee],['Niveau cible',$offer->niveau_cible],['Date limite',$offer->date_limite?->format('d/m/Y')]] as [$lbl,$val])
                @if($val)
                <div style="background:var(--bg);border-radius:.6rem;padding:.85rem">
                    <div style="font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem">{{ $lbl }}</div>
                    <div style="font-weight:600;font-size:.88rem">{{ $val }}</div>
                </div>
                @endif
                @endforeach
            </div>
        </div>

        {{-- Applications --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Candidatures reçues ({{ $offer->applications->count() }})</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Étudiant</th><th>Filière</th><th>Match</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    @forelse($offer->applications as $app)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:.85rem">{{ $app->user->name }}</div>
                            <div style="color:var(--muted);font-size:.74rem">{{ $app->user->email }}</div>
                        </td>
                        <td style="color:var(--muted);font-size:.82rem">{{ $app->user->profile?->filiere ?: '—' }}</td>
                        <td>
                            @if($app->user->profile)
                                @php $sc = $offer->matchScore($app->user->profile) @endphp
                                <span style="font-weight:700;color:{{ $sc>=70?'var(--accent)':($sc>=40?'var(--warning)':'var(--muted)') }}">{{ $sc }}%</span>
                            @else —
                            @endif
                        </td>
                        <td><span class="badge badge-{{ $app->statut_color }}">{{ $app->statut_label }}</span></td>
                        <td style="color:var(--muted);font-size:.78rem">{{ $app->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:1.5rem">Aucune candidature reçue.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT SIDEBAR --}}
    <div class="card" style="position:sticky;top:72px">
        <div class="card-title" style="margin-bottom:1rem">Résumé</div>
        <div style="display:flex;flex-direction:column;gap:.65rem;font-size:.85rem">
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Statut</span>
                <span class="badge badge-{{ $offer->statut==='active'?'green':($offer->statut==='fermee'?'yellow':'gray') }}">{{ ucfirst($offer->statut) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Candidatures</span><strong>{{ $offer->applications->count() }}</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Publiée le</span><span>{{ $offer->created_at->format('d/m/Y') }}</span></div>
        </div>
        <div style="margin-top:1.1rem;padding-top:1rem;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:.5rem">
            <a href="{{ route('admin.offers.edit',$offer) }}" class="btn btn-primary" style="justify-content:center"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary" style="justify-content:center"><i class="fas fa-list"></i> Retour à la liste</a>
        </div>
    </div>

</div>
@endsection
