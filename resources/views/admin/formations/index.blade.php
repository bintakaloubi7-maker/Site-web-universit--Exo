@extends('layouts.admin')

@section('title', 'Gestion des formations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Formations</h1>
    <a href="{{ route('admin.formations.create') }}" class="btn btn-primary">+ Ajouter une formation</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Image</th>
            <th>Titre</th>
            <th>Niveau</th>
            <th>Durée</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($formations as $formation)
            <tr>
                <td>
                @if ($formation->image)
                    <img src="{{ asset('storage/' . $formation->image) }}" style="width: 60px; height: 60px; object-fit: cover;">
                @else
                    —
                @endif
            </td>
                <td>{{ $formation->titre }}</td>
                <td>{{ $formation->niveau }}</td>
                <td>{{ $formation->duree_annees }} an(s)</td>
                <td>
                    <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette formation ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Aucune formation pour l'instant.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection