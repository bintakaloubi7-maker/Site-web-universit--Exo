<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\Formation;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // public function accueil()
    // {
    //     return view('pages.accueil');
    // }
    public function accueil()
    {
        $actualites = Actualite::latest('date_publication')->take(3)->get();
        $nombreFormations = Formation::count();

        return view('pages.accueil', compact('actualites', 'nombreFormations'));
    }

    public function apropos()
    {
        return view('pages.apropos');
    }

    public function formations()
    {
        $formations = Formation::latest()->get();
        return view('pages.formations', compact('formations'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function envoyerContact(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        return back()->with('success', 'Votre message a bien été envoyé !');
    }
}