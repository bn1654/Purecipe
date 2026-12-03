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
        Schema::table('users', function (Blueprint $table) {
            $table->string('login', 50)->nullable()->unique()->after('email');
            $table->foreignId('avatar_id')->nullable()->constrained('images', 'id')->nullOnDelete()->after('login');
            $table->date('registration_date')->nullable()->after('avatar_id');
            $table->foreignId('role_id')->nullable()->constrained('roles', 'id')->nullOnDelete()->after('registration_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['avatar_id']);
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
            $table->dropColumn('registration_date');
            $table->dropColumn('avatar_id');
            $table->dropColumn('login');
        });
    }
};