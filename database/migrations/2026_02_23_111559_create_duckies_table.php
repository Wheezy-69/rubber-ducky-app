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
        Schema::create('duckies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description', 255)->nullable();
            $table->enum('difficulty', ['Low', 'Medium', 'High'])->nullable();
            $table->integer('time_spent_minutes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('duckies');
    }
};
