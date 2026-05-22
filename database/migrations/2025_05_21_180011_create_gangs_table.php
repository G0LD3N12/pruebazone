<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gangs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('tag', 16)->nullable();
            $table->unsignedInteger('points')->default(0);
            $table->unsignedSmallInteger('territories_count')->default(0);
            $table->unsignedSmallInteger('members_count')->default(0);
            $table->timestamps();
            $table->index('points');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gangs');
    }
};
