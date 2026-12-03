@extends('layouts.app')

@section('title', 'Mes favoris')

@section('content')

<div style="max-width:1100px; margin:30px auto;">

    <h1 style="color:#24104f; margin-bottom:25px;">
        ❤️ Mes événements favoris
    </h1>

    @if($favoris->isEmpty())

        <div style="background:white; padding:35px; border-radius:12px; text-align:center;">
            <h3>Vous n'avez pas encore de favoris.</h3>
            <p style="margin:15px 0;">Explorez nos événements et ajoutez ceux qui vous intéressent !</p>

            <a href="{{ route('evenements.index') }}" class="btn">
                Découvrir les événements
            </a>
        </div>

    @else

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:25px;">

            @foreach($favoris as $favori)

                @if($favori->evenement)

                    <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

                        @if($favori->evenement->image)
                            <img src="{{ $favori->evenement->image_url }}"
                                 alt="{{ $favori->evenement->titre }}"
                                 style="width:100%; height:190px; object-fit:cover;">
                        @else
                            <div style="height:190px; background:#e8ddff; display:flex; align-items:center; justify-content:center; color:#6c3ac7;">
                                Aucune image disponible
                            </div>
                        @endif

                        <div style="padding:20px;">

                            <h3 style="color:#24104f;">
                                {{ $favori->evenement->titre }}
                            </h3>

                            <p style="color:#6c3ac7; margin:10px 0;">
                                {{ $favori->evenement->categorie->nom }}
                            </p>

                            <p><strong>Date :</strong> {{ $favori->evenement->date->format('d/m/Y à H:i') }}</p>

                            <p><strong>Lieu :</strong> {{ $favori->evenement->lieu }}</p>

                            <p><strong>Prix :</strong> {{ $favori->evenement->prix }} DT</p>

                            <a href="{{ route('evenements.show', $favori->evenement) }}"
                               class="btn"
                               style="display:inline-block; margin-top:15px;">
                                Voir les détails
                            </a>

                            <form action="{{ route('evenements.defavori', $favori->evenement) }}"
                                  method="POST"
                                  style="margin-top:12px;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background:#dc3545; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer;">
                                    Retirer des favoris ❤️
                                </button>
                            </form>

                        </div>
                    </div>

                @endif

            @endforeach

        </div>

    @endif

</div>

@endsection