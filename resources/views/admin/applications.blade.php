@extends('layouts.app')
@section('title','Candidatures')
@section('page-title','Candidatures reçues')
@section('page-subtitle','Gérez et traitez toutes les candidatures')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes les candidatures ({{ $applications->total() }})</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Étudiant</th><th>Offre</th><th>Filière</th><th>Match</th><th>Date</th><th>Statut actuel</th><th>Changer le statut</th></tr>
            </thead>
            <tbody>
            @forelse($applications as $app)
            <tr>
                <td>
                    <div style="font-weight:600;font-size:.85rem">{{ $app->user->name }}</div>
                    <div style="color:var(--muted);font-size:.72rem">{{ $app->user->email }}</div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.85rem">{{ Str::limit($app->offer->titre,28) }}</div>
                    <div style="color:var(--muted);font-size:.72rem">{{ $app->offer->entreprise }}</div>
                </td>
                <td style="color:var(--muted);font-size:.82rem">{{ $app->user->profile?->filiere ?: '—' }}</td>
                <td>
                    @if($app->user->profile)
                        @php $sc = $app->offer->matchScore($app->user->profile) @endphp
                        <span style="font-weight:700;font-size:.85rem;color:{{ $sc>=70?'var(--accent)':($sc>=40?'var(--warning)':'var(--muted)') }}">{{ $sc }}%</span>
                    @else <span style="color:var(--muted)">—</span>
                    @endif
                </td>
                <td style="color:var(--muted);font-size:.8rem">{{ $app->created_at->format('d/m/Y') }}</td>
                <td><span class="badge badge-{{ $app->statut_color }}">{{ $app->statut_label }}</span></td>
                <td>
                    <form action="{{ route('admin.applications.update', $app) }}" method="POST" style="display:flex;gap:.35rem;align-items:center">
                        @csrf @method('PUT')
                        <select name="statut" class="form-control" style="padding:.35rem .6rem;font-size:.76rem;width:auto;min-width:120px">
                            @foreach(['en_attente'=>'En attente','vue'=>'Vue','retenue'=>'Retenue','refusee'=>'Refusée','acceptee'=>'Acceptée'] as $v=>$l)
                                <option value="{{ $v }}" {{ $app->statut===$v?'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button>
                    </form>
                </td>
            </tr>
            @if($app->lettre_motivation)
            <tr>
                <td colspan="7" style="padding:.4rem 1rem .9rem;background:rgba(0,212,170,.015)">
                    <details>
                        <summary style="cursor:pointer;font-size:.74rem;color:var(--muted);font-weight:600;user-select:none">
                            <i class="fas fa-envelope-open-text"></i> Voir la lettre de motivation
                        </summary>
                        <div style="margin-top:.5rem;padding:.8rem;background:var(--bg);border-radius:.5rem;font-size:.82rem;color:var(--muted);line-height:1.65;border:1px solid var(--border)">
                            {{ $app->lettre_motivation }}
                        </div>
                    </details>
                </td>
            </tr>
            @endif
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2.5rem">Aucune candidature reçue.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $applications->links() }}</div>
</div>
@endsection
