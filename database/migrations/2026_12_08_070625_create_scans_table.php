<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('participant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('rfid_tag');
            $table->string('reader_id');
            $table->timestamp('received_at');
            $table->timestamp('read_at')->nullable();
            $table->json('payload');
            $table->string('processing_status');
            $table->string('processing_detail')->nullable();
            $table->string('dedupe_key')->nullable();
            $table->foreignId('gateway_key_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['event_id', 'received_at']);
            $table->unique('dedupe_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scans');
    }
};