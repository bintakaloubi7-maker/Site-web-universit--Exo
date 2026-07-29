<div class="mb-3">
    <label class="form-label">Titre</label>
    <input type="text" name="titre" class="form-control" value="{{ old('titre', $actualite->titre ?? '') }}">
    @error('titre') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Contenu</label>
    <textarea name="contenu" class="form-control" rows="5">{{ old('contenu', $actualite->contenu ?? '') }}</textarea>
    @error('contenu') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Date de publication</label>
    <input type="date" name="date_publication" class="form-control" value="{{ old('date_publication', isset($actualite) ? $actualite->date_publication->format('Y-m-d') : '') }}">
    @error('date_publication') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @error('image') <small class="text-danger">{{ $message }}</small> @enderror

    @isset($actualite)
        @if ($actualite->image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $actualite->image) }}" alt="{{ $actualite->titre }}" style="max-width: 150px;">
            </div>
        @endif
    @endisset
</div>