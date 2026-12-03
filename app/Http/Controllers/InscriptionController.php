<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InscriptionController extends Controller
{
    // Register for an event
    public function store(Evenement $evenement)
    {
        try {
            DB::transaction(function () use ($evenement) {

                // Lock the event while checking available places
                $evenement = Evenement::where('id', $evenement->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Check if the user is already registered
                $existingInscription = Inscription::where('user_id', auth()->id())
                    ->where('evenement_id', $evenement->id)
                    ->exists();

                if ($existingInscription) {
                    throw ValidationException::withMessages([
                        'inscription' => 'Vous êtes déjà inscrit à cet événement.'
                    ]);
                }

                // Check available places
                $placesReservees = Inscription::where('evenement_id', $evenement->id)
                    ->count();

                if ($placesReservees >= $evenement->nombre_places) {
                    throw ValidationException::withMessages([
                        'inscription' => 'Désolé, cet événement est complet.'
                    ]);
                }

                // Create registration
                Inscription::create([
                    'user_id' => auth()->id(),
                    'evenement_id' => $evenement->id,
                ]);
            });

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Votre inscription a été effectuée avec succès !');
    }

    // Cancel registration
    public function destroy(Evenement $evenement)
    {
        $inscription = Inscription::where('user_id', auth()->id())
            ->where('evenement_id', $evenement->id)
            ->firstOrFail();

        $inscription->delete();

        return back()->with('success', 'Votre inscription a été annulée.');
    }
}