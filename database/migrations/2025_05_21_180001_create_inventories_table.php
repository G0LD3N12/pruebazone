<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            // Drogas / consumibles
            $table->unsignedInteger('drugs_crack')->default(0);
            $table->unsignedInteger('meds')->default(0);
            $table->unsignedInteger('marihuana')->default(0);
            // Items varios
            $table->boolean('phone_book')->default(false);
            $table->unsignedInteger('gun_parts')->default(0);
            $table->unsignedInteger('repair_kits')->default(0);
            $table->boolean('radio')->default(false);
            $table->unsignedInteger('totems')->default(0);
            $table->unsignedInteger('oz_coins_inv')->default(0);
            // Armas (cuenta de munición; 0 = no tiene)
            $table->unsignedInteger('gun_pistol')->default(0);
            $table->unsignedInteger('gun_shotgun')->default(0);
            $table->unsignedInteger('gun_smg')->default(0);
            $table->unsignedInteger('gun_assault')->default(0);
            $table->unsignedInteger('gun_rifle')->default(0);
            $table->boolean('melee')->default(false);
            $table->unsignedInteger('grenades')->default(0);
            $table->unsignedInteger('gifts')->default(0);
            $table->boolean('camera')->default(false);
            // Extras OmegaZone
            $table->unsignedInteger('lockpick')->default(0);
            $table->unsignedInteger('bandages')->default(0);
            $table->unsignedInteger('water_bottles')->default(0);
            $table->unsignedInteger('food_kits')->default(0);
            $table->boolean('mask')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
