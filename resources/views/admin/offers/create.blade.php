@extends('layouts.app')
@section('title','Nouvelle offre')
@section('page-title','Créer une offre')
@section('page-subtitle','Publiez une nouvelle opportunité professionnelle')
@section('content')
<div class="card" style="max-width:680px">
    <form action="{{ route('admin.offers.store') }}" method="POST">
        @csrf
        @include('admin.offers._form')
        <div style="display:flex;gap:.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Publier l'offre</button>
            <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
