@extends('layouts.app')

@section('title', 'Accueil - Université XYZ')

@section('content')

<div style="background-color: var(--navy);">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-lg-8">
                <p class="label-mono mb-3" style="color: var(--amber);">Établissement d'enseignement supérieur</p>
                <h1 class="font-display" style="color: var(--ivory); font-size: 3rem; line-height: 1.1;">
                    Former les esprits qui construiront demain.
                </h1>
                <p class="mt-3 mb-4" style="color: #C9D1E0; font-size: 1.1rem; max-width: 560px;">
                    L'Université XYZ accompagne chaque étudiant vers l'excellence académique et professionnelle, depuis sa première année jusqu'à l'insertion sur le marché du travail.
                </p>
                <a href="{{ route('formations') }}" class="btn btn-amber btn-lg px-4">Découvrir nos formations</a>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                <div class="seal">
                    <div class="seal-inner">Université<br>XYZ</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="border-bottom" style="border-color: var(--line) !important;">
    <div class="container">
        <div class="row text-center py-4">
            <div class="col-4">
                <div class="font-display fs-2">{{ $nombreFormations }}</div>
                <div class="label-mono">Formations</div>
            </div>
            <div class="col-4">
                <div class="font-display fs-2">100%</div>
                <div class="label-mono">Encadrement</div>
            </div>
            <div class="col-4">
                <div class="font-display fs-2">1</div>
                <div class="label-mono">Campus</div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-baseline mb-4">
        <h2 class="font-display mb-0">Dernières actualités</h2>
        <span class="label-mono">Vie de l'établissement</span>
    </div>

    <div class="row">
        @forelse ($actualites as $actualite)
            <div class="col-md-4 mb-4">
                <div class="card-uni h-100 overflow-hidden">
                    @if ($actualite->image)
                        <img src="{{ asset('storage/' . $actualite->image) }}" style="height: 160px; width: 100%; object-fit: cover;">
                    @endif
                    <div class="p-3">
                        <p class="label-mono mb-2">{{ $actualite->date_publication->format('d.m.Y') }}</p>
                        <h5 class="font-display fs-5">{{ $actualite->titre }}</h5>
                        <p class="text-muted small mb-0">{{ Str::limit($actualite->contenu, 100) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucune actualité pour le moment.</p>
        @endforelse
    </div>
</div>

@endsection