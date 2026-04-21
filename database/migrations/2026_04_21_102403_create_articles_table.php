<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            // Champs de ton entité
            $table->string('name');           // texte court (255 caractères max)
            $table->text('description');      // texte long
            $table->string('fichier')->nullable(); // null si aucun fichier n'est envoyé
            // $table->string('statut')->default('actif');   // champ optionnel avec valeur par défaut
            // $table->decimal('prix', 10, 2)->nullable();   // nombre décimal, peut être null
            // $table->date('date_debut')->nullable();        // date

            // Relation vers un utilisateur (clé étrangère)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->timestamps();  // created_at et updated_at
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
