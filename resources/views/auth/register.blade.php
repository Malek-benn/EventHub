@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')

<div style="max-width:500px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

    <h1 style="color:#24104f; text-align:center; margin-bottom:25px;">
        Créer un compte
    </h1>

    @if($errors->any())
        <div style="background:#ffe5e5; color:#a00000; padding:15px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <label for="name">Nom complet</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="email">Adresse email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="password">Mot de passe</label>
        <input
            type="password"
            id="password"
            name="password"
            required
            style="width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px;"
        >

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            style="width:100%; padding:12px; margin:8px 0 25px; border:1px solid #ddd; border-radius:6px;"
        >

        <button type="submit" class="btn" style="width:100%;">
            Créer mon compte
        </button>
    </form>

    <p style="text-align:center; margin-top:20px;">
        Déjà un compte ?
        <a href="{{ route('login') }}" style="color:#6c3ac7;">
            Se connecter
        </a>
    </p>

</div>

@endsection