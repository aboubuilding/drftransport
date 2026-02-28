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
        Schema::create('autorisations', function (Blueprint $table) {
            $table->id();

             $table->string('num_reference')->nullable();
            $table->string('date_autorisation')->nullable();
            $table->tinyInteger('type_autorisation')->nullable();
            $table->bigInteger('exploitant_id')->nullable();
            $table->bigInteger('coupe_id')->nullable();
            $table->bigInteger('importation_id')->nullable();
            $table->bigInteger('direction_id')->nullable();
            
           
            $table->integer('etat')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorisations');
    }
};
