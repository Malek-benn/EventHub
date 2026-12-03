@extends('layouts.app')

@section('title', $evenement->titre)

@section('content')

@php
    $placesReservees = $evenement->inscriptions()->count();

    $estInscrit = auth()->check()
        ? auth()->user()->inscriptions()->where('evenement_id', $evenement->id)->exists()
        : false;

    $placesDisponibles = $evenement->nombre_places - $placesReservees;

    $estFavori = auth()->check()
        ? auth()->user()->favoris()->where('evenement_id', $evenement->id)->exists()
        : false;

    $monAvis = auth()->check()
        ? $evenement->avis()->where('user_id', auth()->id())->first()
        : null;
@endphp

<div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

    @if($evenement->image)
        <img src="{{ $evenement->image_url }}"
             alt="{{ $evenement->titre }}"
             style="width:100%; height:400px; object-fit:cover;">
    @else
        <div style="height:300px; background:#e8ddff; display:flex; align-items:center; justify-content:center; color:#6c3ac7;">
            Aucune image disponible
        </div>
    @endif

    <div style="padding:35px;">

        <h1 style="color:#24104f; margin-bottom:15px;">
            {{ $evenement->titre }}
        </h1>

        <p style="color:#6c3ac7; margin-bottom:25px;">
            {{ $evenement->categorie->nom }}
        </p>

        <hr style="margin-bottom:25px;">

        <h3>Description</h3>

        <p style="margin:15px 0 25px; line-height:1.7;">
            {{ $evenement->description }}
        </p>

        <h3>Informations sur l'événement</h3>

        <div style="margin-top:15px; line-height:2;">
            <p><strong>Date :</strong> {{ $evenement->date->format('d/m/Y à H:i') }}</p>
            <p><strong>Lieu :</strong> {{ $evenement->lieu }}</p>
            <p><strong>Prix :</strong> {{ $evenement->prix }} DT</p>
            <p><strong>Nombre de places :</strong> {{ $evenement->nombre_places }}</p>
            <p><strong>Places disponibles :</strong> {{ max(0, $placesDisponibles) }}</p>
            <p><strong>Organisateur :</strong> {{ $evenement->organisateur->name }}</p>
        </div>

        <hr style="margin:25px 0;">

        <h3>Inscription à l'événement</h3>

        @if(session('error'))
            <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:8px; margin:15px 0;">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:8px; margin:15px 0;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @guest
            <p style="margin:15px 0;">
                Connectez-vous pour vous inscrire ou ajouter cet événement à vos favoris.
            </p>

            <a href="{{ route('login') }}" class="btn">
                Se connecter
            </a>

            <a href="{{ route('register') }}" class="btn">
                S'inscrire
            </a>

        @else

            @if(auth()->user()->role === 'membre')

                @if($estInscrit)
                    <p style="color:green; margin:15px 0;">
                        Vous êtes déjà inscrit à cet événement !
                    </p>

                    <form action="{{ route('evenements.desinscription', $evenement) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Voulez-vous vraiment annuler votre inscription ?')"
                            style="background:#dc3545; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;">
                            Annuler mon inscription
                        </button>
                    </form>

                @elseif($placesDisponibles > 0)

                    <form action="{{ route('evenements.inscription', $evenement) }}" method="POST">
                        @csrf

                        <button type="submit"
                            style="background:#6c3ac7; color:white; padding:12px 25px; border:none; border-radius:8px; cursor:pointer;">
                            S'inscrire à cet événement
                        </button>
                    </form>

                @else
                    <p style="color:red; margin:15px 0;">
                        Désolé, cet événement est complet !
                    </p>
                @endif

                <hr style="margin:25px 0;">

                <h3>Mes favoris ❤️</h3>

                @if($estFavori)
                    <p style="color:green; margin:15px 0;">
                        Cet événement est dans vos favoris !
                    </p>

                    <form action="{{ route('evenements.defavori', $evenement) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            style="background:#dc3545; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;">
                            Retirer des favoris ❤️
                        </button>
                    </form>

                @else
                    <form action="{{ route('evenements.favori', $evenement) }}" method="POST">
                        @csrf

                        <button type="submit"
                            style="background:#e83e8c; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;">
                            Ajouter aux favoris ❤️
                        </button>
                    </form>
                @endif

            @elseif(auth()->user()->role === 'organisateur')

                <p style="color:#6c3ac7; margin:15px 0;">
                    Vous consultez cet événement en tant qu'organisateur.
                </p>

            @endif

        @endguest

        <hr style="margin:30px 0;">

        <h2 style="color:#24104f;">Avis et évaluations ⭐</h2>

        @if($evenement->avis->isEmpty())

            <p style="margin:15px 0;">
                Aucun avis pour le moment. Soyez le premier à donner votre avis !
            </p>

        @else

            @foreach($evenement->avis as $avis)

                <div style="background:#f8f5ff; padding:18px; border-radius:10px; margin:15px 0;">

                    <strong>{{ $avis->user->name }}</strong>

                    <p style="color:#f0ad00; font-size:20px; margin:5px 0;">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $avis->note ? '★' : '☆' }}
                        @endfor
                    </p>

                    <p style="margin-top:8px;">
                        {{ $avis->commentaire ?: 'Aucun commentaire.' }}
                    </p>

                    @if(auth()->check() && auth()->id() === $avis->user_id)

                        <form action="{{ route('evenements.avis.destroy', $evenement) }}"
                              method="POST"
                              style="margin-top:12px;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Voulez-vous supprimer votre avis ?')"
                                style="background:#dc3545; color:white; padding:8px 14px; border:none; border-radius:6px; cursor:pointer;">
                                Supprimer mon avis
                            </button>

                        </form>

                    @endif

                </div>

            @endforeach

        @endif

        @auth

            @if(auth()->user()->role === 'membre')

                <hr style="margin:25px 0;">

                @if($monAvis)

                    <h3>Modifier mon avis</h3>

                    <form action="{{ route('evenements.avis.update', $evenement) }}"
                          method="POST"
                          style="margin-top:15px;">

                        @csrf
                        @method('PUT')

                        <div style="margin-bottom:15px;">
                            <label>Note (de 1 à 5 étoiles)</label>

                            <select name="note" required
                                style="display:block; width:100%; padding:10px; margin-top:5px;">

                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}"
                                        {{ old('note', $monAvis->note) == $i ? 'selected' : '' }}>
                                        {{ $i }} étoile(s)
                                    </option>
                                @endfor

                            </select>
                        </div>

                        <div style="margin-bottom:15px;">
                            <label>Commentaire</label>

                            <textarea name="commentaire" rows="4"
                                style="display:block; width:100%; padding:10px; margin-top:5px;">{{ old('commentaire', $monAvis->commentaire) }}</textarea>
                        </div>

                        <button type="submit"
                            style="background:#6c3ac7; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;">
                            Modifier mon avis
                        </button>

                    </form>

                @else

                    <h3>Laisser un avis</h3>

                    <form action="{{ route('evenements.avis.store', $evenement) }}"
                          method="POST"
                          style="margin-top:15px;">

                        @csrf

                        <div style="margin-bottom:15px;">
                            <label>Note (de 1 à 5 étoiles)</label>

                            <select name="note" required
                                style="display:block; width:100%; padding:10px; margin-top:5px;">

                                <option value="">Choisir une note</option>

                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}"
                                        {{ old('note') == $i ? 'selected' : '' }}>
                                        {{ $i }} étoile(s)
                                    </option>
                                @endfor

                            </select>
                        </div>

                        <div style="margin-bottom:15px;">
                            <label>Commentaire</label>

                            <textarea name="commentaire" rows="4"
                                placeholder="Partagez votre expérience..."
                                style="display:block; width:100%; padding:10px; margin-top:5px;">{{ old('commentaire') }}</textarea>
                        </div>

                        <button type="submit"
                            style="background:#6c3ac7; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;">
                            Publier mon avis
                        </button>

                    </form>

                @endif

            @endif

        @else

            <p style="margin-top:15px;">
                <a href="{{ route('login') }}">Connectez-vous</a>
                pour laisser un avis.
            </p>

        @endauth

        <a href="{{ route('evenements.index') }}" class="btn" style="display:inline-block; margin-top:25px;">
            Retour aux événements
        </a>

    </div>

</div>

@endsection