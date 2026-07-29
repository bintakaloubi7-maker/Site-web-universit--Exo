@extends('layouts.app')

@section('title', 'Nos formations')

@section('content')

<div class="container py-5">
    <p class="label-mono mb-2">Catalogue {{ date('Y') }}</p>
    <h1 class="font-display mb-5">Nos formations</h1>

    @forelse ($formations as $index => $formation)
        <div class="row align-items-center py-4 border-bottom" style="border-color: var(--line) !important;">
            <div class="col-auto">
                <span class="font-display" style="font-size: 2.2rem; color: var(--amber);">
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </span>
            </div>
            @if ($formation->image)
                <div class="col-auto d-none d-md-block">
                    <img src="{{ asset('storage/' . $formation->image) }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
                </div>
            @endif
            <div class="col">
                <span class="label-mono">{{ $formation->niveau }} · {{ $formation->duree_annees }} an(s)</span>
                <h3 class="font-display fs-4 mt-1 mb-1">{{ $formation->titre }}</h3>
                <p class="text-muted mb-0">{{ $formation->description }}</p>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">Aucune formation disponible pour le moment.</p>
    @endforelse
</div>

@endsection