@extends('layouts.app')

@section('title', 'Créer un événement')

@section('content')

<div style="max-width:700px; margin:0 auto; background:white; padding:30px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

    <h1 style="color:#24104f; margin-bottom:25px;">
        Créer un événement
    </h1>

    @if($errors->any())
        <div style="background:#ffe5e5; color:#a00000; padding:15px; border-radius:8px; margin-bottom:20px;">
            <ul style="padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('organisateur.evenements.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="titre">Titre</label>
        <input
            type="text"
            id="titre"
            name="titre"
            value="{{ old('titre') }}"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            required
            rows="5"
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >{{ old('description') }}</textarea>

        <label for="date">Date et heure</label>
        <input
            type="datetime-local"
            id="date"
            name="date"
            value="{{ old('date') }}"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="lieu">Lieu</label>
        <input
            type="text"
            id="lieu"
            name="lieu"
            value="{{ old('lieu') }}"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="prix">Prix (DT)</label>
        <input
            type="number"
            id="prix"
            name="prix"
            value="{{ old('prix', 0) }}"
            min="0"
            step="0.01"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="nombre_places">Nombre de places</label>
        <input
            type="number"
            id="nombre_places"
            name="nombre_places"
            value="{{ old('nombre_places') }}"
            min="1"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="categorie_id">Catégorie</label>
        <select
            id="categorie_id"
            name="categorie_id"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >
            <option value="">Choisir une catégorie</option>

            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>

        <label for="image">Image de l'événement (facultatif)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
            style="width:100%; padding:12px; margin:8px 0 6px; border:1px solid #ddd; border-radius:6px; background:white;"
        >
        <small style="display:block; color:#777; margin-bottom:25px;">
            Formats : JPG, PNG, WEBP — 2 Mo maximum.
        </small>

        <button type="submit" class="btn">
            Créer l'événement
        </button>

        <a href="{{ route('organisateur.evenements.index') }}"
           style="margin-left:15px; color:#6c3ac7; text-decoration:none;">
            Annuler
        </a>

    </form>

</div>

@endsection