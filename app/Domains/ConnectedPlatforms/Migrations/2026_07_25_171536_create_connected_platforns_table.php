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
        Schema::create('connected_platforns', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->enum('platform_name', ['spotify', 'apple_music', 'deezer', 'youtube_music']);
            $table->string('platform_user_id', 150)->nullable();
            $table->text('access_token')->nullable();
            $table->text('refresh_token')->nullable();
            $table->dateTime('expires_at')->default(now())->nullable();
            $table->boolean('is_connected')->nullable();
            $table->foreignUlid('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connected_platforns');
    }
};
