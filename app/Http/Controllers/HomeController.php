<?php

namespace App\Http\Controllers;

use App\Models\Evenement;

class HomeController extends Controller
{
    public function index()
    {
        $nouveauxEvenements = Evenement::with('categorie')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $evenementsPopulaires = Evenement::with('categorie')
            ->withCount('inscriptions')
            ->orderBy('inscriptions_count', 'desc')
            ->take(6)
            ->get();

        return view('home', compact(
            'nouveauxEvenements',
            'evenementsPopulaires'
        ));
    }
}