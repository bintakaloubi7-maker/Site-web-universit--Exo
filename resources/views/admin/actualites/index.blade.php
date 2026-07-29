@extends('layouts.admin')

@section('title', 'Gestion des actualités')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Actualités</h1>
    <a href="{{ route('admin.actualites.create') }}" class="btn btn-primary">+ Ajouter une actualité</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Image</th>
            <th>Titre</th>
            <th>Date de publication</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($actualites as $actualite)
            <tr>
                <td>
                @if ($actualite->image)
                    <img src="{{ asset('storage/' . $actualite->image) }}" style="width: 60px; height: 60px; object-fit: cover;">
                @else
                    —
                @endif
            </td>
                <td>{{ $actualite->titre }}</td>
                <td>{{ $actualite->date_publication->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.actualites.edit', $actualite) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('admin.actualites.destroy', $actualite) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette actualité ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Aucune actualité pour l'instant.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection