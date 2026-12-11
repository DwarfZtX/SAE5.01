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
        Schema::create('annonce_hotes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId("annonce_id")->constrained();
            $table->string("adresse")->nullable();
            $table->string("capacite")->nullable();
            $table->string("equipements")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonce_hotes');
    }
};
