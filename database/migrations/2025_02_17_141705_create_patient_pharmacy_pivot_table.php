<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patient_pharmacy', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Patient::class)->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('pharmacy_id');
            $table->foreign('pharmacy_id')->references('id')->on('pharmacies')->cascadeOnDelete();

            $table->string('external_patient_id');
            $table->timestamps();

            $table->unique(['patient_id', 'pharmacy_id']);
            $table->unique(['pharmacy_id', 'external_patient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_pharmacy');
    }
};
