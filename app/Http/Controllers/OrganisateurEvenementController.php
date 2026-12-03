<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            'image' => 'nullable|url',
        ]);

        Evenement::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'date' => $request->date,
            'lieu' => $request->lieu,
            'prix' => $request->prix,
            'nombre_places' => $request->nombre_places,
            'categorie_id' => $request->categorie_id,
            'image' => $request->image,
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
            'image' => 'nullable|url',
        ]);

        $evenement->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'date' => $request->date,
            'lieu' => $request->lieu,
            'prix' => $request->prix,
            'nombre_places' => $request->nombre_places,
            'categorie_id' => $request->categorie_id,
            'image' => $request->image,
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
}