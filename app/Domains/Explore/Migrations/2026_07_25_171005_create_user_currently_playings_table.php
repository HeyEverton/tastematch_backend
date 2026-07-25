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
        Schema::create('user_currently_playings', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('track_name', 200);
            $table->string('artist_name', 200);
            $table->string('album_cover', 255)->nullable();
            $table->string('platform_name', 50)->nullable();
            $table->boolean('is_playing')->nullable();
            $table->dateTime('started_at')->default(now())->nullable();
            $table->foreignUlid('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_currently_playings');
    }
};
