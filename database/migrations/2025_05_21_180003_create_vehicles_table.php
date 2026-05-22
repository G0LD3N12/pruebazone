<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedSmallInteger('model_id'); // GTA SA model id
            $table->string('plate', 16)->nullable();
            $table->unsignedTinyInteger('color1')->default(0);
            $table->unsignedTinyInteger('color2')->default(0);
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
            $table->index('owner_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
