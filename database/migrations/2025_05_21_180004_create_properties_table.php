<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 24); // casa | negocio | fabrica | gasolinera | estacionamiento (cast en modelo)
            $table->string('address', 120);
            $table->decimal('price', 14, 2)->default(0);
            $table->timestamps();
            $table->index(['type', 'owner_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
