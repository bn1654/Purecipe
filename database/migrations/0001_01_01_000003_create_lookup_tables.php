<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
        });

        Schema::create('recipe_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
        });

        Schema::create('commentary_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
        });

        Schema::create('report_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
        Schema::dropIfExists('units');
        Schema::dropIfExists('report_statuses');
        Schema::dropIfExists('commentary_statuses');
        Schema::dropIfExists('recipe_statuses');
        Schema::dropIfExists('roles');
    }
};