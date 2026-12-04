<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {

        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('path', 255);
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->foreignId('default_unit_id')->nullable()->constrained('units', 'id')->nullOnDelete();
            $table->integer('carbohydrates')->nullable();
            $table->integer('lipids')->nullable();
            $table->integer('proteins')->nullable();
            $table->integer('calories')->nullable();
        });

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->foreignId('author_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->date('creation_date');
            $table->integer('cooking_time')->nullable()->comment('in minutes');
            $table->integer('likes')->default(0);
            $table->foreignId('status_id')->constrained('recipe_statuses', 'id');
        });

        Schema::create('recipe_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->unique(['recipe_id', 'category_id']);
        });

        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->integer('quantity');
            $table->unique(['recipe_id', 'ingredient_id']);
        });

        Schema::create('recipe_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('image_id')->constrained('images', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->unique('image_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_images');
        Schema::dropIfExists('recipe_ingredients');
        Schema::dropIfExists('recipe_categories');
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('images');
    }
};