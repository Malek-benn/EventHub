@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 750px; margin: 40px auto;">

    <h1 style="color: #6c3fc5; margin-bottom: 25px;">
        Modifier un événement
    </h1>

    @if ($errors->any())
        <div style="background: #ffe5e5; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('organisateur.evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <label>Titre</label>
            <input type="text" name="titre" value="{{ old('titre', $evenement->titre) }}" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 18px;">
            <label>Description</label>
            <textarea name="description" rows="5" required
                style="width: 100%; padding: 10px; margin-top: 5px;">{{ old('description', $evenement->description) }}</textarea>
        </div>

        <div style="margin-bottom: 18px;">
            <label>Date et heure</label>
            <input type="datetime-local" name="date"
                value="{{ old('date', $evenement->date->format('Y-m-d\TH:i')) }}" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 18px;">
            <label>Lieu</label>
            <input type="text" name="lieu" value="{{ old('lieu', $evenement->lieu) }}" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 18px;">
            <label>Prix (DT)</label>
            <input type="number" name="prix" min="0" step="0.01"
                value="{{ old('prix', $evenement->prix) }}" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 18px;">
            <label>Nombre de places</label>
            <input type="number" name="nombre_places" min="1"
                value="{{ old('nombre_places', $evenement->nombre_places) }}" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 18px;">
            <label>Catégorie</label>
            <select name="categorie_id" required
                style="width: 100%; padding: 10px; margin-top: 5px;">
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                        {{ old('categorie_id', $evenement->categorie_id) == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 25px;">
            <label>Image de l'événement</label>

            @if ($evenement->image)
                <div style="margin: 10px 0;">
                    <img src="{{ $evenement->image_url }}" alt="{{ $evenement->titre }}"
                        style="max-width: 250px; max-height: 160px; object-fit: cover; border-radius: 8px; display: block;">
                    <label style="display: inline-block; margin-top: 8px; font-size: 14px;">
                        <input type="checkbox" name="supprimer_image" value="1">
                        Supprimer l'image actuelle
                    </label>
                </div>
            @endif

            <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                style="width: 100%; padding: 10px; margin-top: 5px; background: white;">
            <small style="display: block; color: #777; margin-top: 5px;">
                {{ $evenement->image ? 'Choisir un fichier remplacera l\'image actuelle. ' : '' }}Formats : JPG, PNG, WEBP — 2 Mo maximum.
            </small>
        </div>

        <button type="submit"
            style="background: #6c3fc5; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer;">
            Enregistrer les modifications
        </button>

        <a href="{{ route('organisateur.evenements.index') }}"
            style="margin-left: 12px; color: #6c3fc5;">
            Annuler
        </a>

    </form>

</div>

@endsection