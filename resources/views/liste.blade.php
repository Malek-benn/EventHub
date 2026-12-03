@extends('layouts.app')

@section('title', 'Nos événements')

@section('content')

<h1 style="color:#24104f; margin-bottom:25px;">
    Découvrez nos événements
</h1>

<!-- Search and filters -->

<form action="{{ route('evenements.index') }}" method="GET"
      style="background:white; padding:25px; border-radius:12px; margin-bottom:30px; display:flex; flex-wrap:wrap; gap:15px;">

    <!-- Search -->
    <input
        type="text"
        name="search"
        placeholder="Rechercher un événement..."
        value="{{ request('search') }}"
        style="flex:1; min-width:200px; padding:12px; border:1px solid #ddd; border-radius:6px;"
    >

    <!-- Category -->
    <select name="categorie_id"
            style="flex:1; min-width:200px; padding:12px; border:1px solid #ddd; border-radius:6px;">

        <option value="">Toutes les catégories</option>

        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}"
                {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                {{ $categorie->nom }}
            </option>
        @endforeach

    </select>

    <!-- Minimum price -->
    <input
        type="number"
        name="prix_min"
        placeholder="Prix minimum"
        min="0"
        step="0.01"
        value="{{ request('prix_min') }}"
        style="flex:1; min-width:140px; padding:12px; border:1px solid #ddd; border-radius:6px;"
    >

    <!-- Maximum price -->
    <input
        type="number"
        name="prix_max"
        placeholder="Prix maximum"
        min="0"
        step="0.01"
        value="{{ request('prix_max') }}"
        style="flex:1; min-width:140px; padding:12px; border:1px solid #ddd; border-radius:6px;"
    >

    <!-- Location -->
    <input
        type="text"
        name="lieu"
        placeholder="Ville / lieu"
        value="{{ request('lieu') }}"
        style="flex:1; min-width:160px; padding:12px; border:1px solid #ddd; border-radius:6px;"
    >

    <!-- Sorting -->
    <select name="tri"
            style="flex:1; min-width:180px; padding:12px; border:1px solid #ddd; border-radius:6px;">

        <option value="date" {{ request('tri', 'date') == 'date' ? 'selected' : '' }}>
            Date (plus proche)
        </option>

        <option value="date_desc" {{ request('tri') == 'date_desc' ? 'selected' : '' }}>
            Date (plus éloignée)
        </option>

        <option value="prix" {{ request('tri') == 'prix' ? 'selected' : '' }}>
            Prix croissant
        </option>

        <option value="prix_desc" {{ request('tri') == 'prix_desc' ? 'selected' : '' }}>
            Prix décroissant
        </option>

        <option value="titre" {{ request('tri') == 'titre' ? 'selected' : '' }}>
            Titre (A-Z)
        </option>

        <option value="titre_desc" {{ request('tri') == 'titre_desc' ? 'selected' : '' }}>
            Titre (Z-A)
        </option>

    </select>

    <!-- Available seats -->
    <label style="display:flex; align-items:center; gap:8px; padding:10px;">
        <input
            type="checkbox"
            name="disponible"
            value="1"
            {{ request('disponible') == '1' ? 'checked' : '' }}
        >
        Places disponibles uniquement
    </label>

    <!-- Filter button -->
    <button type="submit" class="btn">
        Filtrer
    </button>

    <!-- Reset -->
    <a href="{{ route('evenements.index') }}"
       style="padding:10px 20px; color:#6c3ac7; text-decoration:none;">
        Réinitialiser
    </a>

</form>

<!-- Number of results -->

<p style="margin-bottom:20px; color:#6c3ac7;">
    <strong>{{ $evenements->count() }}</strong>
    événement(s) trouvé(s).
</p>

<!-- Events -->

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:25px;">

    @forelse($evenements as $evenement)

        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

            <!-- Event image -->
            @if($evenement->image)
                <img src="{{ $evenement->image_url }}"
                     alt="{{ $evenement->titre }}"
                     style="width:100%; height:200px; object-fit:cover;">
            @else
                <div style="height:200px; background:#e8ddff; display:flex; align-items:center; justify-content:center; color:#6c3ac7;">
                    Aucune image disponible
                </div>
            @endif

            <div style="padding:20px;">

                <h2 style="color:#24104f; margin-bottom:10px;">
                    {{ $evenement->titre }}
                </h2>

                <p style="color:#6c3ac7; margin-bottom:10px;">
                    {{ $evenement->categorie->nom }}
                </p>

                <p>
                    <strong>Date :</strong>
                    {{ $evenement->date->format('d/m/Y H:i') }}
                </p>

                <p>
                    <strong>Lieu :</strong>
                    {{ $evenement->lieu }}
                </p>

                <p>
                    <strong>Prix :</strong>
                    {{ $evenement->prix }} DT
                </p>

                <p>
                    <strong>Places :</strong>
                    {{ $evenement->nombre_places }}
                </p>

                <a href="{{ route('evenements.show', $evenement->id) }}"
                   class="btn"
                   style="margin-top:15px;">
                    Voir les détails
                </a>

            </div>
        </div>

    @empty

        <p>Aucun événement ne correspond à votre recherche.</p>

    @endforelse

</div>

@endsection