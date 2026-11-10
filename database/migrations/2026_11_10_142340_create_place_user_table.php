<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_user', function (Blueprint $table) {
            $table->foreignId('place_id')->constrained('places')->cascadeOnDelete()->autoincrement();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_favorite')->default(false);
            $table->boolean('send_forecast')->default(false);

            // Clé primaire composite
            $table->primary(['place_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_user');
    }
};