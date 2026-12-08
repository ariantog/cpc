<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('display_name');
            $table->string('rfid_tag');
            $table->timestamp('race_started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedSmallInteger('current_station_sequence')->nullable();
            $table->string('awaiting')->nullable();
            $table->boolean('dnf')->default(false);
            $table->timestamps();

            $table->unique(['event_id', 'rfid_tag']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};