<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Lightit\Shared\Domain\Enums\ChartNoteState;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chart_notes', function (Blueprint $table) {
            $table->id();
            $table->string('form_answer_group_id')->unique();
            $table->string('state')->default(ChartNoteState::Created->value);
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_notes');
    }

};
