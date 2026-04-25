@extends('layouts.app')
@section('title','Modifier l\'offre')
@section('page-title','Modifier l\'offre')
@section('page-subtitle', $offer->titre)
@section('content')
<div class="card" style="max-width:680px">
    <form action="{{ route('admin.offers.update',$offer) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.offers._form', ['offer' => $offer])
        <div style="display:flex;gap:.75rem;margin-top:1rem">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
            <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
