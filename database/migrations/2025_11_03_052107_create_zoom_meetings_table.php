<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('zoom_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_schedule_id')->constrained()->onDelete('cascade');
            $table->string('meeting_id');
            $table->string('topic');
            $table->text('start_url');
            $table->text('join_url');
            $table->string('password')->nullable();
            $table->dateTime('start_time');
            $table->integer('duration');
            $table->string('status')->default('waiting');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('zoom_meetings');
    }
};