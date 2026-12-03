<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Favori;

class FavoriController extends Controller
{
    // Display the user's favorite events
    public function index()
    {
        $favoris = Favori::where('user_id', auth()->id())
            ->with('evenement.categorie')
            ->latest()
            ->get();

        return view('favoris.index', compact('favoris'));
    }

    // Add an event to favorites
    public function store(Evenement $evenement)
    {
        $existe = Favori::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Cet événement est déjà dans vos favoris.');
        }

        Favori::create([
            'user_id' => auth()->id(),
            'evenement_id' => $evenement->id,
        ]);

        return back()->with('success', 'Événement ajouté à vos favoris !');
    }

    // Remove an event from favorites
    public function destroy(Evenement $evenement)
    {
        $favori = Favori::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->firstOrFail();

        $favori->delete();

        return back()->with('success', 'Événement retiré de vos favoris.');
    }
}