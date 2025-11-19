<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recordings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zoom_meeting_id')->constrained('zoom_meetings')->onDelete('cascade');
            $table->string('zoom_meeting_uuid')->nullable();
            $table->string('zoom_recording_id')->nullable();
            $table->string('topic')->nullable();
            $table->text('play_url')->nullable();
            $table->enum('status', ['available', 'deleted'])->default('available');
            $table->timestamp('recorded_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recordings');
    }
};
