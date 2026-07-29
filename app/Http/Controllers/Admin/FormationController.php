<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::latest()->get();
        return view('admin.formations.index', compact('formations'));
    }

    public function create()
    {
        return view('admin.formations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'niveau' => 'required|string|max:100',
            'description' => 'required|string',
            'duree_annees' => 'required|integer|min:1|max:10',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('formations', 'public');
        }

        Formation::create($validated);

        return redirect()->route('admin.formations.index')
            ->with('success', 'Formation créée avec succès.');
    }
    public function edit(Formation $formation)
    {
        return view('admin.formations.edit', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'niveau' => 'required|string|max:100',
        'description' => 'required|string',
        'duree_annees' => 'required|integer|min:1|max:10',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        // Supprime l'ancienne image si elle existe
        if ($formation->image) {
            Storage::disk('public')->delete($formation->image);
        }
        $validated['image'] = $request->file('image')->store('formations', 'public');
    }

    $formation->update($validated);

    return redirect()->route('admin.formations.index')
        ->with('success', 'Formation mise à jour.');
}

    // public function destroy(Formation $formation)
    // {
    //     $formation->delete();

    //     return redirect()->route('admin.formations.index')
    //         ->with('success', 'Formation supprimée.');
    // }
    public function destroy(Formation $formation)
{
    if ($formation->image) {
        Storage::disk('public')->delete($formation->image);
    }

    $formation->delete();

    return redirect()->route('admin.formations.index')
        ->with('success', 'Formation supprimée.');
}
}