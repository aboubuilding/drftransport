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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();

            $table->string('libelle')->nullable();
            $table->string('description')->nullable();
            $table->bigInteger('type_produit_id')->nullable();
            $table->tinyInteger('forme_id')->nullable();
            $table->tinyInteger('sous_categorie_id')->nullable();
            $table->tinyInteger('nature_id')->nullable();
            $table->tinyInteger('type_autorisation')->nullable();
           
            $table->integer('etat')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
