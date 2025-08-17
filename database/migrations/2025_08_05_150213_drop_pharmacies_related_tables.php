<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('patient_pharmacy_id');
        });
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('patient_pharmacy');
        Schema::dropIfExists('pharmacies');
    }

    public function down(): void
    {
        //
    }
};
