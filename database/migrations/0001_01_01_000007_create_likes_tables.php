<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {

        Schema::create('likes', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->boolean('is_like')->default(true);

            $table->primary(['user_id', 'recipe_id']);
        });

        Schema::create('commentary_likes', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->foreignId('commentary_id')->constrained('commentaries', 'id')->cascadeOnDelete();
            $table->boolean('is_like')->default(true);

            $table->primary(['user_id', 'commentary_id']);
        });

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