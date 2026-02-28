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
        Schema::create('detail_autorisations', function (Blueprint $table) {
            $table->id();

            $table->float('quantite_a_transporte')->nullable();
            $table->bigInteger('autorisation_id')->nullable();
            $table->bigInteger('coupe_id')->nullable();
            $table->bigInteger('importation_id')->nullable();
            $table->bigInteger('produit_id')->nullable();
            $table->bigInteger('produit_scillage_id')->nullable();
          
           
            $table->integer('etat')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_autorisations');
    }
};
