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
        // Recipe votes: composite PK (user_id, recipe_id) => one vote per user.
        Schema::create('likes', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->boolean('is_like')->default(true);

            $table->primary(['user_id', 'recipe_id']);
        });

        // Commentary votes: composite PK (user_id, commentary_id).
        Schema::create('commentary_likes', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->foreignId('commentary_id')->constrained('commentaries', 'id')->cascadeOnDelete();
            $table->boolean('is_like')->default(true);

            $table->primary(['user_id', 'commentary_id']);
        });

        // Counters moved into dedicated vote tables.
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn('likes');
        });

        Schema::table('commentaries', function (Blueprint $table) {
            $table->dropColumn('likes');
        });

        Schema::table('commentaries', function (Blueprint $table) {
            $table->dropColumn('dislikes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->integer('likes')->default(0);
        });

        Schema::table('commentaries', function (Blueprint $table) {
            $table->integer('likes')->default(0);
        });

        Schema::table('commentaries', function (Blueprint $table) {
            $table->integer('dislikes')->default(0);
        });

        Schema::dropIfExists('commentary_likes');
        Schema::dropIfExists('likes');
    }
};