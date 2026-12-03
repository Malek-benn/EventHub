<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    // Add a review
    public function store(Request $request, Evenement $evenement)
    {
        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $existe = Avis::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Vous avez déjà laissé un avis pour cet événement.');
        }

        Avis::create([
            'user_id' => auth()->id(),
            'evenement_id' => $evenement->id,
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        return back()->with('success', 'Votre avis a été ajouté avec succès !');
    }

    // Update a review
    public function update(Request $request, Evenement $evenement)
    {
        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $avis = Avis::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->firstOrFail();

        $avis->update([
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        return back()->with('success', 'Votre avis a été modifié avec succès !');
    }

    // Delete a review
    public function destroy(Evenement $evenement)
    {
        $avis = Avis::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->firstOrFail();

        $avis->delete();

        return back()->with('success', 'Votre avis a été supprimé.');
    }
}