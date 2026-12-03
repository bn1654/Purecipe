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
        // ===== Cooking Steps =====
        Schema::create('steps', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255)->nullable();
            $table->foreignId('step_image_id')->nullable()->constrained('images', 'id')->nullOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->unique('step_image_id');
        });

        // ===== Notes =====
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->text('text')->nullable();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
        });

        // ===== Commentaries =====
        Schema::create('commentaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->date('publish_date');
            $table->text('text');
            $table->integer('likes')->default(0);
            $table->integer('dislikes')->default(0);
            $table->foreignId('status_id')->constrained('commentary_statuses', 'id');
        });

        // ===== Recipe Reports =====
        Schema::create('recipe_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained('recipes', 'id')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->string('reason', 255);
            $table->foreignId('status_id')->constrained('report_statuses', 'id');
            $table->date('report_date');
        });

        // ===== Commentary Reports =====
        Schema::create('commentary_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commentary_id')->constrained('commentaries', 'id')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users', 'id')->cascadeOnDelete();
            $table->string('reason', 255);
            $table->foreignId('status_id')->constrained('report_statuses', 'id');
            $table->date('report_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentary_reports');
        Schema::dropIfExists('recipe_reports');
        Schema::dropIfExists('commentaries');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('steps');
    }
};