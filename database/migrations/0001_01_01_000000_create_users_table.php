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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Identidad SAMP
            $table->string('username', 24)->unique();
            $table->string('email', 120)->unique();
            $table->string('password');
            $table->string('sex', 1)->default('M'); // M / F (cast en modelo)
            // Estado RP
            $table->unsignedInteger('level')->default(1);
            $table->decimal('money', 14, 2)->default(0);
            $table->unsignedInteger('oz_coins')->default(0);
            $table->unsignedInteger('reputation_current')->default(0);
            $table->unsignedInteger('reputation_max')->default(7);
            $table->unsignedInteger('arrests')->default(0);
            $table->string('phone', 20)->nullable();
            $table->string('code', 20)->nullable(); // #Cod OmegaZone
            $table->unsignedTinyInteger('health')->default(100); // 0-100
            $table->unsignedTinyInteger('armor')->default(0);    // 0-100
            $table->unsignedSmallInteger('skin_id')->default(0); // ID skin SAMP 0..311 (asset personajes-260/{id}.png)
            $table->unsignedInteger('hours_played')->default(0);
            $table->unsignedBigInteger('job1_id')->nullable()->index();
            $table->unsignedBigInteger('job2_id')->nullable()->index();
            $table->timestamp('vip_until')->nullable();
            // Auditor\u00eda
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_ip', 45)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
