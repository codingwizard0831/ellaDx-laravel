<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('ehr_id');

            $table->foreignId('patient_id')
                ->constrained('patients');

            $table->integer('unread_messages_counter')->default(0);

            $table->timestamp('last_opened_at')
                ->nullable();
            $table->timestamp('last_reminder_at')
                ->nullable();

            $table->timestamps();

            $table->unique(['patient_id', 'ehr_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
