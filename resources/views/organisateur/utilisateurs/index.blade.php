@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')

<style>
    .users-page {
        max-width: 1200px;
        margin: 35px auto;
        padding: 20px;
    }

    .users-header {
        margin-bottom: 30px;
    }

    .users-header h1 {
        color: #29213d;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .users-header p {
        color: #777;
    }

    .users-table-container {
        background: white;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .users-table th,
    .users-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .users-table th {
        color: #777;
        font-size: 13px;
        background: #faf9ff;
    }

    .users-table td {
        color: #444;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .role-membre {
        background: #e5f0ff;
        color: #2563a6;
    }

    .role-organisateur {
        background: #f0e5ff;
        color: #6941a5;
    }

    .delete-btn {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 8px 13px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .delete-btn:hover {
        background: #c0392b;
    }

    .empty-message {
        text-align: center;
        color: #888;
        padding: 25px;
    }

    .users-count {
        margin-bottom: 20px;
        color: #6941a5;
        font-weight: bold;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #6941a5;
        text-decoration: none;
        font-weight: bold;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="users-page">

    {{-- Page heading --}}
    <div class="users-header">
        <h1>Gestion des utilisateurs</h1>
        <p>Consultez et gérez les comptes inscrits sur EventHub.</p>
    </div>

    <a href="{{ route('organisateur.dashboard') }}" class="back-link">
        ← Retour au tableau de bord
    </a>

    {{-- Success message --}}
    @if(session('success'))
        <div style="background:#e5ffe9; color:#176b2c; padding:15px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message --}}
    @if(session('error'))
        <div style="background:#ffe5e5; color:#a12626; padding:15px; border-radius:8px; margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="users-table-container">

        <p class="users-count">
            Nombre total d'utilisateurs : {{ $utilisateurs->count() }}
        </p>

        @if($utilisateurs->isEmpty())

            <p class="empty-message">
                Aucun utilisateur enregistré.
            </p>

        @else

            <table class="users-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date d'inscription</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($utilisateurs as $utilisateur)

                        <tr>
                            <td>{{ $utilisateur->id }}</td>

                            <td>{{ $utilisateur->name }}</td>

                            <td>{{ $utilisateur->email }}</td>

                            <td>
                                @if($utilisateur->role === 'organisateur')
                                    <span class="role-badge role-organisateur">
                                        Organisateur / Admin
                                    </span>
                                @else
                                    <span class="role-badge role-membre">
                                        Membre
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $utilisateur->created_at->format('d/m/Y') }}
                            </td>

                            <td>

                                @if($utilisateur->id !== auth()->id())

                                    <form
                                        action="{{ route('organisateur.utilisateurs.destroy', $utilisateur->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce compte ? Cette action est irréversible.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Supprimer
                                        </button>
                                    </form>

                                @else

                                    <span style="color:#888; font-size:13px;">
                                        Compte actuel
                                    </span>

                                @endif

                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        @endif

    </div>

</div>

@endsection