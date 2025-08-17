<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_payment_links', function (Blueprint $table) {
            $table->id();
            $table->string('patient_id');
            $table->string('payment_link_id');
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->integer('price_in_cents');
            $table->string('stripe_price_id');
            $table->string('url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_payment_links');
    }
};
