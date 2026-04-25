@extends('layouts.app')
@section('title','Offres')
@section('page-title','Gestion des Offres')
@section('page-subtitle','Publiez et gérez les opportunités professionnelles')
@section('topbar-actions')
    <a href="{{ route('admin.offers.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nouvelle offre</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes les offres ({{ $offers->total() }})</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Offre</th><th>Type</th><th>Localisation</th><th>Filière cible</th><th>Limite</th><th>Candidatures</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($offers as $o)
            <tr>
                <td><div style="font-weight:600;font-size:.875rem">{{ $o->titre }}</div><div style="color:var(--muted);font-size:.75rem">{{ $o->entreprise }}</div></td>
                <td><span class="badge badge-{{ $o->type_badge_color }}">{{ $o->type_label }}</span></td>
                <td style="color:var(--muted);font-size:.82rem"><i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> {{ $o->localisation }}</td>
                <td style="font-size:.82rem;color:var(--muted)">{{ $o->filiere_ciblee ?: '—' }}</td>
                <td style="font-size:.8rem;color:var(--muted)">{{ $o->date_limite?->format('d/m/Y') ?: '—' }}</td>
                <td><span class="badge badge-accent">{{ $o->applications_count }}</span></td>
                <td><span class="badge badge-{{ $o->statut==='active'?'green':($o->statut==='fermee'?'yellow':'gray') }}">{{ ucfirst($o->statut) }}</span></td>
                <td>
                    <div style="display:flex;gap:.35rem">
                        <a href="{{ route('admin.offers.show',$o) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.offers.edit',$o) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.offers.destroy',$o) }}" method="POST" onsubmit="return confirm('Supprimer cette offre ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:2rem">Aucune offre.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $offers->links() }}</div>
</div>
@endsection
