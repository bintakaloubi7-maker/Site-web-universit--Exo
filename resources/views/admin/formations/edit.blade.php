@extends('layouts.admin')

@section('title', 'Modifier la formation')

@section('content')
<h1>Modifier la formation</h1>

<form action="{{ route('admin.formations.update', $formation) }}" method="POST" enctype="multipart/form-data">    @csrf
    @method('PUT')
    @include('admin.formations.form')

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection