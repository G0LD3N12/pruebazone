<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 24)->unique();
            $table->string('label', 60); // "S1", "S2", "S3 Privado", "S4"
            $table->string('ip', 120);
            $table->unsignedSmallInteger('port')->default(7777);
            $table->unsignedSmallInteger('max_players')->default(900);
            $table->boolean('is_private')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servers');
    }
};
