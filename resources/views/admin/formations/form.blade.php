<div class="mb-3">
    <label class="form-label">Titre</label>
    <input type="text" name="titre" class="form-control" value="{{ old('titre', $formation->titre ?? '') }}">
    @error('titre') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Niveau</label>
    <input type="text" name="niveau" class="form-control" value="{{ old('niveau', $formation->niveau ?? '') }}" placeholder="Ex: Licence, Master">
    @error('niveau') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $formation->description ?? '') }}</textarea>
    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Durée (en années)</label>
    <input type="number" name="duree_annees" class="form-control" value="{{ old('duree_annees', $formation->duree_annees ?? 1) }}" min="1" max="10">
    @error('duree_annees') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @error('image') <small class="text-danger">{{ $message }}</small> @enderror

    @isset($formation)
        @if ($formation->image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->titre }}" style="max-width: 150px;">
            </div>
        @endif
    @endisset
</div>