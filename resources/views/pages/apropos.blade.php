@extends('layouts.app')

@section('title', 'À propos')

@section('content')

<div class="container py-5">
    <p class="label-mono mb-2">Notre histoire</p>
    <h1 class="font-display mb-4">À propos de l'Université XYZ</h1>

    <div class="row">
        <div class="col-lg-7">
            <p style="font-size: 1.05rem;">
                L'Université XYZ est un établissement d'enseignement supérieur fondé pour offrir une formation académique exigeante, tournée vers les réalités professionnelles. Depuis sa création, elle accompagne des générations d'étudiants dans la construction de leur parcours.
            </p>
            <p style="font-size: 1.05rem;">
                Notre pédagogie repose sur trois piliers : la rigueur académique, l'ouverture sur le monde professionnel, et un accompagnement individualisé de chaque étudiant tout au long de son cursus.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="p-4" style="background-color: #fff; border: 1px solid var(--line); border-radius: 4px;">
                <p class="label-mono mb-3">Nos engagements</p>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 pb-3 border-bottom" style="border-color: var(--line) !important;">
                        <strong class="font-display d-block">Excellence académique</strong>
                        <span class="text-muted small">Des programmes exigeants, régulièrement actualisés.</span>
                    </li>
                    <li class="mb-3 pb-3 border-bottom" style="border-color: var(--line) !important;">
                        <strong class="font-display d-block">Ouverture professionnelle</strong>
                        <span class="text-muted small">Des formations pensées avec le monde du travail.</span>
                    </li>
                    <li>
                        <strong class="font-display d-block">Accompagnement</strong>
                        <span class="text-muted small">Un suivi individuel du premier au dernier jour.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection