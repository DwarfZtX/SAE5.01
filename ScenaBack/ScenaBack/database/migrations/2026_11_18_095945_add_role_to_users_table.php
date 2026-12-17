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
        Schema::table("users", function (Blueprint $table) {
            $table->string("role")->default("user");
            $table->string("bio")->nullable();
            $table->string("persoPic")->nullable();
            $table->string("numtel")->nullable();
        });
    }
    public function down(): void
    {
        Schema::table("users", function (Blueprint $table) {
            $table->dropColumn("role");
            $table->dropColumn("bio");
            $table->dropColumn("persoPic");
            $table->dropColumn("numtel");
        });
    }
};
