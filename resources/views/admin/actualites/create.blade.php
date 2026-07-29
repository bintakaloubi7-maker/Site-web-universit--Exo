@extends('layouts.admin')

@section('title', 'Ajouter une actualité')

@section('content')
<h1>Ajouter une actualité</h1>

<form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data">    @csrf
    @include('admin.actualites.form')

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection