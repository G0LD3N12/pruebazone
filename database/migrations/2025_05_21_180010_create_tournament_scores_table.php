<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournament_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('player_name', 60);
            $table->unsignedInteger('points')->default(0);
            $table->timestamps();
            $table->unique(['tournament_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_scores');
    }
};
