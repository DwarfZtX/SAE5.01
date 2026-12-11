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
        Schema::create('annonce_groupes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId("annonce_id")->constrained();
            $table->string("recherche")->nullable();
            $table->string("style")->nullable();
            $table->string("adresse")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonce_groupes');
    }
};
