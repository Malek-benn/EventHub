<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evenement;
use App\Models\Category;

class EvenementController extends Controller
{
    public function index(Request $request)
    {
        $query = Evenement::with('categorie');

        // Search by title or description
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filter by minimum price
        if ($request->filled('prix_min')) {
            $query->where('prix', '>=', $request->prix_min);
        }

        // Filter by maximum price
        if ($request->filled('prix_max')) {
            $query->where('prix', '<=', $request->prix_max);
        }

        // Filter by location
        if ($request->filled('lieu')) {
            $query->where('lieu', 'like', '%' . $request->lieu . '%');
        }

        // Show only events with available seats
        if ($request->filled('disponible') && $request->disponible == '1') {
            $query->whereRaw(
                '(SELECT COUNT(*) FROM inscriptions
                WHERE inscriptions.evenement_id = evenements.id)
                < evenements.nombre_places'
            );
        }

        // Sorting
        $tri = $request->get('tri', 'date');

        if ($tri === 'prix') {
            $query->orderBy('prix', 'asc');
        } elseif ($tri === 'prix_desc') {
            $query->orderBy('prix', 'desc');
        } elseif ($tri === 'date_desc') {
            $query->orderBy('date', 'desc');
        } elseif ($tri === 'titre') {
            $query->orderBy('titre', 'asc');
        } elseif ($tri === 'titre_desc') {
            $query->orderBy('titre', 'desc');
        } else {
            $query->orderBy('date', 'asc');
        }

        $evenements = $query->get();
        $categories = Category::orderBy('nom', 'asc')->get();

        return view('liste', compact('evenements', 'categories'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $evenement = Evenement::with([
            'categorie',
            'organisateur',
            'avis.user'
        ])->findOrFail($id);

        return view('details', compact('evenement'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}