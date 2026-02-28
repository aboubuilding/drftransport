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
        Schema::create('detail_coupes', function (Blueprint $table) {
            $table->id();

          
            $table->bigInteger('coupe_id')->nullable();
            $table->bigInteger('essence_id')->nullable();
              $table->float('nombre_pied')->nullable();
              $table->float('volume')->nullable();
           
           
            $table->integer('etat')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_coupes');
    }
};
