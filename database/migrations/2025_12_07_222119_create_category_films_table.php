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
        Schema::create('category_films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable(false)->constrained('categories')->onDelete('cascade');
            $table->foreignId('film_id')->nullable(false)->constrained('films')->onDelete('cascade');
            $table->unique(['category_id', 'film_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_films');
    }
};
