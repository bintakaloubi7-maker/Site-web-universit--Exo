<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;

class ActualiteController extends Controller
{
    public function index()
    {
        $actualites = Actualite::latest()->get();
        return view('admin.actualites.index', compact('actualites'));
    }

    public function create()
    {
        return view('admin.actualites.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'contenu' => 'required|string',
        'date_publication' => 'required|date',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('actualites', 'public');
    }

    Actualite::create($validated);

    return redirect()->route('admin.actualites.index')
        ->with('success', 'Actualité créée avec succès.');
}

    public function edit(Actualite $actualite)
    {
        return view('admin.actualites.edit', compact('actualite'));
    }

    public function update(Request $request, Actualite $actualite)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'contenu' => 'required|string',
        'date_publication' => 'required|date',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        if ($actualite->image) {
            Storage::disk('public')->delete($actualite->image);
        }
        $validated['image'] = $request->file('image')->store('actualites', 'public');
    }

    $actualite->update($validated);

    return redirect()->route('admin.actualites.index')
        ->with('success', 'Actualité mise à jour.');
}

    public function destroy(Actualite $actualite)
{
    if ($actualite->image) {
        Storage::disk('public')->delete($actualite->image);
    }

    $actualite->delete();

    return redirect()->route('admin.actualites.index')
        ->with('success', 'Actualité supprimée.');
}
}