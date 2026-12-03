@extends('layouts.app')

@section('title', 'Mes événements')

@section('content')

<h1 style="color:#24104f; margin-bottom:25px;">
    Mes événements
</h1>

<a href="{{ route('organisateur.evenements.create') }}"
   class="btn"
   style="margin-bottom:25px;">
    + Créer un événement
</a>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:25px;">

    @forelse($evenements as $evenement)

        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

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

                <div style="display:flex; gap:10px; margin-top:15px; flex-wrap:wrap;">

                    <a href="{{ route('organisateur.evenements.edit', $evenement->id) }}"
                       class="btn">
                        Modifier
                    </a>

                    <form action="{{ route('organisateur.evenements.destroy', $evenement->id) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet événement ?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn"
                                style="background:#dc3545;">
                            Supprimer
                        </button>

                    </form>

                </div>

            </div>
        </div>

    @empty

        <p>Vous n'avez pas encore créé d'événement.</p>

    @endforelse

</div>

@endsection