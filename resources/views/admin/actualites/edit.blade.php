@extends('layouts.admin')

@section('title', 'Modifier l\'actualité')

@section('content')
<h1>Modifier l'actualité</h1>

<form action="{{ route('admin.actualites.update', $actualite) }}" method="POST" enctype="multipart/form-data">    @csrf
    @method('PUT')
    @include('admin.actualites.form')

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection