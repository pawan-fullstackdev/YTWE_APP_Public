<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zoom_meeting_registrants', function (Blueprint $table) {
            $table->id();
            $table->string('meeting_id');
            $table->string('email')->index();
            $table->string('first_name')->nullable();
            $table->string('registrant_id')->nullable();
            $table->string('join_url')->nullable();
            $table->enum('status', ['registered', 'cancelled'])->default('registered');
            $table->boolean('is_manual')->default(false);
            $table->boolean('is_auto')->default(true);
            $table->boolean('is_recurring_exempt')->default(false);
            $table->timestamps();

            $table->unique(['meeting_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zoom_meeting_registrants');
    }
};
