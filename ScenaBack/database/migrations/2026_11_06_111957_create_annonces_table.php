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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained();
            $table->string('titre');
            $table->string('contenu');

            $table->string("type")->nullable();
            $table->string("statut")->nullable();

            /*$table->string("adresse");

            $table->float("prix");

            $table->timestamp("date_dispo_start");
            $table->timestamp("date_dispo_end");*/
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
