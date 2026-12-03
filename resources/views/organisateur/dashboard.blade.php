@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<style>
    .dashboard {
        max-width: 1200px;
        margin: 35px auto;
        padding: 20px;
    }

    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 30px;
        color: #29213d;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #777;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        border-left: 5px solid #805ad5;
    }

    .stat-card h3 {
        color: #777;
        font-size: 14px;
        font-weight: normal;
        margin-bottom: 12px;
    }

    .stat-card .number {
        font-size: 30px;
        font-weight: bold;
        color: #29213d;
    }

    .dashboard-section {
        background: white;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
    }

    .dashboard-section h2 {
        color: #29213d;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .quick-link {
        display: block;
        padding: 18px;
        background: #f5f0ff;
        color: #6941a5;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        transition: 0.2s;
    }

    .quick-link:hover {
        background: #e9ddff;
        transform: translateY(-2px);
    }

    .recent-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recent-table th,
    .recent-table td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .recent-table th {
        color: #777;
        font-size: 13px;
    }

    .recent-table td {
        color: #444;
    }

    .empty-message {
        color: #888;
        text-align: center;
        padding: 20px;
    }

    @media (max-width: 600px) {
        .recent-table {
            font-size: 12px;
        }

        .recent-table th,
        .recent-table td {
            padding: 8px 5px;
        }
    }
</style>

<div class="dashboard">

    {{-- Dashboard heading --}}
    <div class="dashboard-header">
        <h1>Bienvenue, {{ auth()->user()->name }} !</h1>
        <p>Voici un aperçu de l'activité de votre plateforme EventHub.</p>
    </div>

    {{-- Statistics --}}
    <div class="stats-grid">

        <div class="stat-card">
            <h3>Utilisateurs</h3>
            <div class="number">{{ $totalUtilisateurs }}</div>
        </div>

        <div class="stat-card">
            <h3>Membres</h3>
            <div class="number">{{ $totalMembres }}</div>
        </div>

        <div class="stat-card">
            <h3>Organisateurs</h3>
            <div class="number">{{ $totalOrganisateurs }}</div>
        </div>

        <div class="stat-card">
            <h3>Événements</h3>
            <div class="number">{{ $totalEvenements }}</div>
        </div>

        <div class="stat-card">
            <h3>Inscriptions</h3>
            <div class="number">{{ $totalInscriptions }}</div>
        </div>

        <div class="stat-card">
            <h3>Avis publiés</h3>
            <div class="number">{{ $totalAvis }}</div>
        </div>

        <div class="stat-card">
            <h3>Événements à venir</h3>
            <div class="number">{{ $evenementsAVenir }}</div>
        </div>

    </div>

    {{-- Quick management links --}}
    <div class="dashboard-section">
        <h2>Gestion de la plateforme</h2>

        <div class="quick-links">

            <a href="{{ route('organisateur.evenements.index') }}" class="quick-link">
                📅 Gérer les événements
            </a>

            <a href="{{ route('organisateur.evenements.create') }}" class="quick-link">
                ➕ Ajouter un événement
            </a>

            <a href="{{ route('organisateur.utilisateurs.index') }}" class="quick-link">
                👥 Gérer les utilisateurs
            </a>

            <a href="{{ route('evenements.index') }}" class="quick-link">
                🌍 Voir les événements publics
            </a>

        </div>
    </div>

    {{-- Recent registrations --}}
    <div class="dashboard-section">
        <h2>Inscriptions récentes</h2>

        @if($inscriptionsRecentes->isEmpty())

            <p class="empty-message">
                Aucune inscription pour le moment.
            </p>

        @else

            <table class="recent-table">
                <thead>
                    <tr>
                        <th>Membre</th>
                        <th>Événement</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($inscriptionsRecentes as $inscription)
                        <tr>
                            <td>
                                {{ $inscription->user->name ?? 'Utilisateur inconnu' }}
                            </td>

                            <td>
                                {{ $inscription->evenement->titre ?? 'Événement supprimé' }}
                            </td>

                            <td>
                                {{ $inscription->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif
    </div>

</div>

@endsection