<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->constrained('servers')->cascadeOnDelete();
            $table->unsignedSmallInteger('players_online')->default(0);
            $table->boolean('is_online')->default(true);
            $table->timestamp('updated_at')->useCurrent();
            $table->index(['server_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_stats');
    }
};
