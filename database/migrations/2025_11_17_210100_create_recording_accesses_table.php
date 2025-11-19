<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recording_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recording_id')->constrained('recordings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'active', 'expired', 'denied'])->default('active');
            $table->timestamp('access_started_at')->nullable();
            $table->timestamp('access_expires_at')->nullable();
            $table->timestamp('session_deducted_at')->nullable();
            $table->timestamps();

            $table->unique(['recording_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recording_accesses');
    }
};
