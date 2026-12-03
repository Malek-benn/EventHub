<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // Display all users
    public function index()
    {
        $utilisateurs = User::orderBy('created_at', 'desc')->get();

        return view('organisateur.utilisateurs.index', compact('utilisateurs'));
    }

    // Delete a user
    public function destroy(User $user)
    {
        // Prevent the admin from deleting their own account
        if ($user->id === auth()->id()) {
            return redirect()->route('organisateur.utilisateurs.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Delete the user's associated data
        $user->inscriptions()->delete();
        $user->favoris()->delete();
        $user->avis()->delete();
        $user->evenementsOrganises()->delete();

        // Delete the user
        $user->delete();

        return redirect()->route('organisateur.utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}