<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('produit_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('titre', 150);
            $table->text('description');
            $table->decimal('prix', 10, 2);
            $table->decimal('quantite', 10, 2);
            $table->string('unite', 30);
            $table->date('date_recolte')->nullable();
            $table->boolean('disponible')->default(true);

            $table->timestamps();

            $table->index(['produit_id', 'disponible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
