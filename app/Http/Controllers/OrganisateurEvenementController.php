<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Evenement;
use App\Models\Category;

class OrganisateurEvenementController extends Controller
{
    // Display the organizer's events
    public function index()
    {
        $evenements = Evenement::with('categorie')
            ->where('organisateur_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('organisateur.evenements.index', compact('evenements'));
    }

    // Display the form to create an event
    public function create()
    {
        $categories = Category::orderBy('nom', 'asc')->get();

        return view('organisateur.evenements.create', compact('categories'));
    }

    // Save a new event
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'lieu' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'nombre_places' => 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Enregistrer l'image (si fournie) dans storage/app/public/evenements
        $cheminImage = null;

        if ($request->hasFile('image')) {
            $cheminImage = $request->file('image')->store('evenements', 'public');
        }

        Evenement::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'date' => $request->date,
            'lieu' => $request->lieu,
            'prix' => $request->prix,
            'nombre_places' => $request->nombre_places,
            'categorie_id' => $request->categorie_id,
            'image' => $cheminImage,
            'organisateur_id' => auth()->id(),
        ]);

        return redirect()
            ->route('organisateur.evenements.index')
            ->with('success', 'Événement créé avec succès !');
    }

    // Display the form to edit an event
    public function edit(string $id)
    {
        $evenement = Evenement::where('organisateur_id', auth()->id())
            ->findOrFail($id);

        $categories = Category::orderBy('nom', 'asc')->get();

        return view('organisateur.evenements.edit', compact('evenement', 'categories'));
    }

    // Update an event
    public function update(Request $request, string $id)
    {
        $evenement = Evenement::where('organisateur_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'lieu' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'nombre_places' => 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Par défaut, on garde l'image actuelle
        $cheminImage = $evenement->image;

        if ($request->hasFile('image')) {
            // Nouvelle image : on supprime l'ancienne puis on enregistre la nouvelle
            $this->supprimerFichierImage($evenement->image);
            $cheminImage = $request->file('image')->store('evenements', 'public');
        } elseif ($request->boolean('supprimer_image')) {
            // Case "Supprimer l'image actuelle" cochée
            $this->supprimerFichierImage($evenement->image);
            $cheminImage = null;
        }

        $evenement->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'date' => $request->date,
            'lieu' => $request->lieu,
            'prix' => $request->prix,
            'nombre_places' => $request->nombre_places,
            'categorie_id' => $request->categorie_id,
            'image' => $cheminImage,
        ]);

        return redirect()
            ->route('organisateur.evenements.index')
            ->with('success', 'Événement modifié avec succès !');
    }

    // Delete an event
    public function destroy(string $id)
    {
        $evenement = Evenement::where('organisateur_id', auth()->id())
            ->findOrFail($id);

        // Supprimer aussi le fichier image du disque
        $this->supprimerFichierImage($evenement->image);

        $evenement->delete();

        return redirect()
            ->route('organisateur.evenements.index')
            ->with('success', 'Événement supprimé avec succès !');
    }

    public function dashboard()
    {
        $totalUtilisateurs = \App\Models\User::count();

        $totalMembres = \App\Models\User::where('role', 'membre')->count();

        $totalOrganisateurs = \App\Models\User::where('role', 'organisateur')->count();

        $totalEvenements = \App\Models\Evenement::count();

        $totalInscriptions = \App\Models\Inscription::count();

        $totalAvis = \App\Models\Avis::count();

        $evenementsAVenir = \App\Models\Evenement::where('date', '>=', now())->count();

        $inscriptionsRecentes = \App\Models\Inscription::with([
            'user',
            'evenement'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('organisateur.dashboard', compact(
            'totalUtilisateurs',
            'totalMembres',
            'totalOrganisateurs',
            'totalEvenements',
            'totalInscriptions',
            'totalAvis',
            'evenementsAVenir',
            'inscriptionsRecentes'
        ));
    }

    // Supprime un fichier image du disque (ignore les anciennes URL externes)
    private function supprimerFichierImage(?string $chemin): void
    {
        if ($chemin && !Str::startsWith($chemin, ['http://', 'https://'])) {
            Storage::disk('public')->delete($chemin);
        }
    }
}