<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_notes', function (Blueprint $table) {
            $table->timestamp('last_reminder_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('chart_notes', function (Blueprint $table) {
            $table->dropColumn('last_reminder_at');
        });
    }
};
