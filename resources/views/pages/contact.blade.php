@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<div class="container py-5">
    <div class="row">
        <div class="col-lg-5 mb-4">
            <p class="label-mono mb-2">Restons en contact</p>
            <h1 class="font-display mb-3">Contactez-nous</h1>
            <p class="text-muted">
                Une question sur nos formations, une démarche d'inscription, ou simplement envie d'en savoir plus ? Écrivez-nous, nous vous répondons rapidement.
            </p>
        </div>

        <div class="col-lg-7">
            <div class="p-4" style="background-color: #fff; border: 1px solid var(--line); border-radius: 4px;">
                <form method="POST" action="{{ route('contact.envoyer') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="label-mono mb-2">Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}">
                        @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="label-mono mb-2">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="label-mono mb-2">Message</label>
                        <textarea name="message" class="form-control" rows="4">{{ old('message') }}</textarea>
                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-amber px-4">Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection