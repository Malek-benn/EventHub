@extends('layouts.app')

@section('title', 'Se connecter')

@section('content')

<div style="max-width:500px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

    <h1 style="color:#24104f; text-align:center; margin-bottom:25px;">
        Se connecter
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

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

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
            style="width:100%; padding:12px; margin:8px 0 25px; border:1px solid #ddd; border-radius:6px;"
        >

        <button type="submit" class="btn" style="width:100%;">
            Se connecter
        </button>
    </form>

    <p style="text-align:center; margin-top:20px;">
        Pas encore de compte ?
        <a href="{{ route('register') }}" style="color:#6c3ac7;">
            Créer un compte
        </a>
    </p>

</div>

@endsection