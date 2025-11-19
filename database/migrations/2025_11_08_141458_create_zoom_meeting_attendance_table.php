<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zoom_meeting_attendance', function (Blueprint $table) {
            $table->id();
            $table->string('meeting_uuid');
            $table->string('email')->nullable()->index();
            $table->string('name')->nullable();
            $table->timestamp('join_time')->nullable();
            $table->timestamp('leave_time')->nullable();
            $table->integer('duration')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zoom_meeting_attendance');
    }
};
