@extends('layouts.app')
@section('title','Mon Profil')
@section('page-title','Mon Profil')
@section('page-subtitle','Enrichissez votre profil pour augmenter vos chances')

@section('content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;align-items:start">

    {{-- Sidebar --}}
    <div style="position:sticky;top:72px;display:flex;flex-direction:column;gap:1rem">
        <div class="card" style="text-align:center">
            <div style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--indigo));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#0a0e1a;margin:0 auto .9rem">
                {{ strtoupper(substr($user->name,0,2)) }}
            </div>
            <div style="font-weight:800;font-size:1rem">{{ $user->name }}</div>
            <div style="color:var(--muted);font-size:.78rem;margin:.2rem 0 .75rem">{{ $user->email }}</div>
            @if($profile)
            <div style="display:flex;gap:.35rem;flex-wrap:wrap;justify-content:center;margin-bottom:1.1rem">
                @if($profile->filiere)<span class="badge badge-blue">{{ $profile->filiere }}</span>@endif
                @if($profile->niveau)<span class="badge badge-purple">{{ $profile->niveau }}</span>@endif
            </div>
            {{-- Score ring SVG --}}
            <svg width="96" height="96" viewBox="0 0 96 96" style="display:block;margin:0 auto .4rem">
                <circle cx="48" cy="48" r="40" fill="none" stroke="var(--border)" stroke-width="7"/>
                <circle cx="48" cy="48" r="40" fill="none" stroke="var(--accent)" stroke-width="7"
                    stroke-dasharray="{{ round(2*3.14159*40,2) }}"
                    stroke-dashoffset="{{ round(2*3.14159*40*(1 - $profile->score/100),2) }}"
                    stroke-linecap="round" transform="rotate(-90 48 48)"/>
                <text x="48" y="54" text-anchor="middle" fill="var(--accent)"
                      font-family="Syne,sans-serif" font-size="15" font-weight="800">
                    {{ number_format($profile->score,0) }}%
                </text>
            </svg>
            <div style="font-size:.72rem;color:var(--muted);margin-bottom:1rem">Score d'attractivité</div>
            @endif
        </div>

        {{-- Score tips --}}
        @if($profile)
        <div class="card">
            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.65rem">Pour améliorer votre score</div>
            @foreach([['Bio',!!$profile->bio,10],['Téléphone',!!$profile->phone,5],['LinkedIn',!!$profile->linkedin,15],['GitHub',!!$profile->github,15],['Portfolio',!!$profile->portfolio,10]] as [$lbl,$done,$pts])
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.4rem;font-size:.8rem">
                <span style="display:flex;align-items:center;gap:.4rem;color:{{ $done?'var(--text)':'var(--muted)' }}">
                    <i class="fas fa-{{ $done?'check-circle':'circle' }}" style="color:{{ $done?'var(--accent)':'var(--border)' }};font-size:.85rem"></i>{{ $lbl }}
                </span>
                <span style="color:{{ $done?'var(--muted)':'var(--warning)' }};font-weight:600">+{{ $pts }}%</span>
            </div>
            @endforeach
            <div style="margin-top:.6rem;font-size:.72rem;color:var(--muted)">+3% par compétence ajoutée (max 30%)</div>
        </div>
        @endif
    </div>

    {{-- Form --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Modifier mes informations</span></div>

        <form action="{{ route('student.profile.update') }}" method="POST">
            @csrf @method('PUT')

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.7rem">Informations personnelles</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone',$profile?->phone) }}" placeholder="+212 6 00 00 00 00">
                </div>
                <div class="form-group">
                    <label class="form-label">Filière</label>
                    <select name="filiere" class="form-control">
                        @foreach(['Informatique','Finance','Marketing','Droit','Gestion','Communication','Autre'] as $f)
                            <option value="{{ $f }}" {{ old('filiere',$profile?->filiere)===$f?'selected':'' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Niveau</label>
                    <select name="niveau" class="form-control">
                        @foreach(['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat'] as $n)
                            <option value="{{ $n }}" {{ old('niveau',$profile?->niveau)===$n?'selected':'' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group span-2">
                    <label class="form-label">Bio / Présentation</label>
                    <textarea name="bio" class="form-control" placeholder="Parlez de vous, de vos ambitions professionnelles...">{{ old('bio',$profile?->bio) }}</textarea>
                </div>
            </div>

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin:1.1rem 0 .7rem">Liens professionnels</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-linkedin" style="color:#0A66C2"></i> LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control" value="{{ old('linkedin',$profile?->linkedin) }}" placeholder="https://linkedin.com/in/...">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-github"></i> GitHub</label>
                    <input type="url" name="github" class="form-control" value="{{ old('github',$profile?->github) }}" placeholder="https://github.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-globe" style="color:var(--indigo)"></i> Portfolio</label>
                    <input type="url" name="portfolio" class="form-control" value="{{ old('portfolio',$profile?->portfolio) }}" placeholder="https://monsite.com">
                </div>
            </div>

            <div style="font-size:.68rem;font-weight:700;color:var(--muted);letter-spacing:.08em;text-transform:uppercase;margin:1.1rem 0 .7rem">Compétences</div>
            <div class="form-group">
                <label class="form-label">Mes compétences</label>
                <input type="text" name="competences" class="form-control"
                    value="{{ old('competences', implode(', ', $profile?->competences ?? [])) }}"
                    placeholder="Laravel, Vue.js, Python, SQL...">
                <div class="form-hint">Séparez chaque compétence par une virgule.</div>
            </div>

            @if(!empty($profile?->competences))
            <div style="display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:1rem">
                @foreach($profile->competences as $sk)
                    <span class="badge badge-accent" style="padding:.28rem .7rem">{{ $sk }}</span>
                @endforeach
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <ul style="list-style:none">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
        </form>
    </div>

</div>
@endsection
