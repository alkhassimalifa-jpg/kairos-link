@extends('layouts.app')
@section('title','Étudiants')
@section('page-title','Étudiants inscrits')
@section('page-subtitle','Consultez et gérez les profils étudiants')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(268px,1fr));gap:1rem">
    @forelse($students as $student)
    <a href="{{ route('admin.students.show', $student) }}"
       class="card"
       style="display:block;transition:all .2s;border-color:var(--border)"
       onmouseover="this.style.borderColor='var(--accent)';this.style.transform='translateY(-3px)'"
       onmouseout="this.style.borderColor='var(--border)';this.style.transform='none'">

        <div style="display:flex;align-items:center;gap:.85rem;margin-bottom:.9rem">
            <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--indigo));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:.9rem;font-weight:800;color:#0a0e1a;flex-shrink:0">
                {{ strtoupper(substr($student->name,0,2)) }}
            </div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:var(--text)">{{ $student->name }}</div>
                <div style="color:var(--muted);font-size:.72rem">{{ $student->email }}</div>
            </div>
        </div>

        @if($student->profile)
        <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:.75rem">
            @if($student->profile->filiere)<span class="badge badge-blue">{{ $student->profile->filiere }}</span>@endif
            @if($student->profile->niveau)<span class="badge badge-purple">{{ $student->profile->niveau }}</span>@endif
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.35rem">
            <span style="font-size:.74rem;color:var(--muted)">Score attractivité</span>
            <span style="font-family:'Syne',sans-serif;font-weight:800;font-size:.9rem;color:var(--accent)">{{ number_format($student->profile->score,1) }}%</span>
        </div>
        <div class="match-bar"><div class="match-fill" style="width:{{ min(100,$student->profile->score) }}%"></div></div>
        @else
        <div style="font-size:.78rem;color:var(--muted)">Profil non complété</div>
        @endif
    </a>
    @empty
    <div style="grid-column:1/-1;text-align:center;color:var(--muted);padding:3rem">Aucun étudiant inscrit.</div>
    @endforelse
</div>

<div class="pagination">{{ $students->links() }}</div>
@endsection
