<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Evenement;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class EventHubSeeder extends Seeder
{
    public function run(): void
    {
        // Get the administrator password from the environment
        $adminPassword = env('EVENTHUB_ADMIN_PASSWORD');

        // Stop if no password has been configured
        if (empty($adminPassword)) {
            throw new RuntimeException(
                'Please configure EVENTHUB_ADMIN_PASSWORD in your .env file.'
            );
        }

        // Create or retrieve the organizer
        $organisateur = User::updateOrCreate(
            ['email' => 'admin@eventhub.com'],
            [
                'name' => 'Admin EventHub',
                'password' => Hash::make($adminPassword),
                'role' => 'organisateur',
            ]
        );

        // Create or retrieve categories
        $concert = Category::firstOrCreate(['nom' => 'Concert']);
        $atelier = Category::firstOrCreate(['nom' => 'Atelier']);
        $hackathon = Category::firstOrCreate(['nom' => 'Hackathon']);
        $conference = Category::firstOrCreate(['nom' => 'Conférence']);

        // Event 1
        Evenement::updateOrCreate(
            ['titre' => 'Festival de Musique'],
            [
                'description' => 'Un grand festival de musique avec plusieurs artistes et groupes.',
                'date' => '2026-12-15 18:00:00',
                'lieu' => 'Tunis',
                'prix' => 25,
                'nombre_places' => 200,
                'categorie_id' => $concert->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );

        // Event 2
        Evenement::updateOrCreate(
            ['titre' => 'Atelier de Développement Web'],
            [
                'description' => 'Un atelier pratique pour apprendre les bases du développement web.',
                'date' => '2026-12-20 09:00:00',
                'lieu' => 'Sousse',
                'prix' => 10,
                'nombre_places' => 50,
                'categorie_id' => $atelier->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );

        // Event 3
        Evenement::updateOrCreate(
            ['titre' => 'Hackathon 2026'],
            [
                'description' => 'Un événement de programmation où les participants créent des projets innovants.',
                'date' => '2027-01-10 08:00:00',
                'lieu' => 'Sfax',
                'prix' => 0,
                'nombre_places' => 100,
                'categorie_id' => $hackathon->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );

        // Event 4 - ENHYPEN
        Evenement::updateOrCreate(
            ['titre' => 'ENHYPEN World Tour'],
            [
                'description' => 'An unforgettable night with ENHYPEN! Enjoy an amazing K-pop concert, incredible performances and unforgettable moments with ENGENEs.',
                'date' => '2027-02-15 19:00:00',
                'lieu' => 'Tunis',
                'prix' => 150,
                'nombre_places' => 5000,
                'categorie_id' => $concert->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );

        // Event 5 - TSYP17
        Evenement::updateOrCreate(
            ['titre' => 'TSYP17'],
            [
                'description' => 'Join students, young professionals and engineering enthusiasts for an exciting experience of innovation, networking, competitions and knowledge sharing.',
                'date' => '2027-03-20 09:00:00',
                'lieu' => 'Tunis',
                'prix' => 30,
                'nombre_places' => 1000,
                'categorie_id' => $conference->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );

        // Event 6
        Evenement::updateOrCreate(
            ['titre' => 'AI and Innovation Conference'],
            [
                'description' => 'Discover the latest developments in artificial intelligence, technology and innovation through talks and interactive sessions.',
                'date' => '2027-04-05 10:00:00',
                'lieu' => 'Sousse',
                'prix' => 20,
                'nombre_places' => 300,
                'categorie_id' => $conference->id,
                'organisateur_id' => $organisateur->id,
                'image' => null,
            ]
        );
    }
}