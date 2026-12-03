@extends('layouts.app')

@section('title', 'Accueil - EventHub')

@section('content')

<div style="background:linear-gradient(135deg, #24104f, #6c3ac7); color:white; padding:55px 35px; border-radius:15px; margin-bottom:40px; text-align:center;">

    <h1 style="font-size:36px; margin-bottom:15px;">
        Bienvenue sur EventHub !
    </h1>

    <p style="font-size:18px; margin-bottom:25px;">
        Découvrez les meilleurs événements et participez à des expériences inoubliables.
    </p>

    <a href="{{ route('evenements.index') }}"
       style="background:white; color:#6c3ac7; padding:12px 25px; border-radius:6px; text-decoration:none; font-weight:bold;">
        Explorer les événements
    </a>

</div>


<h2 style="color:#24104f; margin-bottom:20px;">
    Nouveaux événements
</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin-bottom:45px;">

    @forelse($nouveauxEvenements as $evenement)

        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

            @if($evenement->image)
                <img src="{{ $evenement->image_url }}" alt="{{ $evenement->titre }}" style="width:100%; height:180px; object-fit:cover;">
            @else
                <div style="height:180px; background:#e8ddff; display:flex; align-items:center; justify-content:center; color:#6c3ac7;">
                    Aucune image disponible
                </div>
            @endif

            <div style="padding:20px;">
                <h3 style="color:#24104f; margin-bottom:10px;">
                    {{ $evenement->titre }}
                </h3>

                <p>{{ $evenement->categorie->nom }}</p>
                <p>{{ $evenement->lieu }}</p>
                <p>{{ $evenement->prix }} DT</p>

                <a href="{{ route('evenements.show', $evenement->id) }}" class="btn" style="margin-top:12px;">
                    Voir les détails
                </a>
            </div>

        </div>

    @empty
        <p>Aucun nouvel événement disponible.</p>
    @endforelse

</div>


<h2 style="color:#24104f; margin-bottom:20px;">
    Événements populaires
</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px;">

    @forelse($evenementsPopulaires as $evenement)

        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

            @if($evenement->image)
                <img src="{{ $evenement->image_url }}" alt="{{ $evenement->titre }}" style="width:100%; height:180px; object-fit:cover;">
            @else
                <div style="height:180px; background:#e8ddff; display:flex; align-items:center; justify-content:center; color:#6c3ac7;">
                    Aucune image disponible
                </div>
            @endif

            <div style="padding:20px;">
                <h3 style="color:#24104f; margin-bottom:10px;">
                    {{ $evenement->titre }}
                </h3>

                <p>{{ $evenement->categorie->nom }}</p>
                <p>{{ $evenement->lieu }}</p>
                <p>{{ $evenement->inscriptions_count }} inscription(s)</p>

                <a href="{{ route('evenements.show', $evenement->id) }}" class="btn" style="margin-top:12px;">
                    Voir les détails
                </a>
            </div>

        </div>

    @empty
        <p>Aucun événement populaire disponible.</p>
    @endforelse

</div>

@endsection