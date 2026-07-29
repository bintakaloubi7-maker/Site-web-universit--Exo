@extends('layouts.admin')

@section('title', 'Ajouter une formation')

@section('content')
<h1>Ajouter une formation</h1>

<form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.formations.form')

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection