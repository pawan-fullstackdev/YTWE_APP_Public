<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meeting_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zoom_meeting_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('join_time')->nullable();
            $table->dateTime('leave_time')->nullable();
            $table->integer('duration')->default(0); // in minutes
            $table->enum('status', ['invited', 'joined', 'absent'])->default('invited');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['zoom_meeting_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('meeting_attendances');
    }
};
