<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();

            $table->string('titre');
            $table->text('description');
            $table->dateTime('date');
            $table->string('lieu');
            $table->decimal('prix', 8, 2)->default(0);
            $table->unsignedInteger('nombre_places');

            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            $table->foreignId('organisateur_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};