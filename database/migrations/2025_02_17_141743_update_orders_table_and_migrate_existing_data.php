<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Lightit\Fifty410\Orders\Domain\Models\Order;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

return new class extends Migration {

    private function migrateExistingData(): void
    {
        DB::transaction(function () {
            $defaultPharmacy = DB::table('pharmacies')
                ->where('code', 'health_warehouse')
                ->first();

            if (!$defaultPharmacy) {
                $pharmacyId = DB::table('pharmacies')->insertGetId([
                    'code' => 'health_warehouse',
                    'name' => 'Health Warehouse',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                /** @phpstan-ignore-next-line  */
                $pharmacyId = $defaultPharmacy->id;
            }

            // Create patient_pharmacy entries and update orders
            Patient::query()
                ->lazyById()
                ->each(function (Patient $patient) use ($pharmacyId) {
                    $patientPharmacyId = DB::table('patient_pharmacy')
                        ->insertGetId([
                            'patient_id' => $patient->id,
                            'pharmacy_id' => $pharmacyId,
                            /** @phpstan-ignore-next-line  */
                            'external_patient_id' => $patient->pharmacy_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                    DB::table('orders')
                        ->where('patient_id', $patient->id)
                        ->update(['patient_pharmacy_id' => $patientPharmacyId]);
                });
        });
    }

    private function rollbackDataMigration(): void
    {
        DB::transaction(function () {
            DB::table('orders')
                ->orderBy('id')
                ->chunk(100, function ($orders) {
                    foreach ($orders as $order) {
                        $patientId = DB::table('patient_pharmacy')
                            /** @phpstan-ignore-next-line */
                            ->where('id', $order->patient_pharmacy_id)
                            ->value('patient_id');

                        if ($patientId) {
                            DB::table('orders')
                                /** @phpstan-ignore-next-line */
                                ->where('id', $order->id)
                                ->update(['patient_id' => $patientId]);
                        }
                    }
                });
        });
    }


    public function up(): void
    {
        // 1. Add patient_pharmacy_id as nullable first
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('patient_pharmacy_id')
                ->nullable()
                ->references('id')
                ->on('patient_pharmacy')
                ->cascadeOnDelete();

            $table->renameColumn('pharmacy_order_id', 'external_order_id');
        });

        $this->migrateExistingData();

        Schema::table('orders', function (Blueprint $table) {
            // 3. Make patient_pharmacy_id non-nullable after data migration
            $table->foreignId('patient_pharmacy_id')->nullable(false)->change();

            // 4. Add unique constraint
            $table->unique(['patient_pharmacy_id', 'external_order_id']);

            // 5. Remove old patient_id column
            $table->dropForeign(['patient_id']);
            $table->dropColumn('patient_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // 1. Add back patient_id fk allowing null entries
            $table->foreignIdFor(Patient::class)->nullable()->constrained()->cascadeOnDelete();
        });

        // 2. Migrate data back
        $this->rollbackDataMigration();

        Schema::table('orders', function (Blueprint $table) {
            // 3. Make patient_id non-nullable
            $table->foreignIdFor(Patient::class)->nullable(false)->change();

            // 4. Remove new columns/constraints
            $table->dropUnique(['patient_pharmacy_id', 'external_order_id']);
            $table->renameColumn('external_order_id', 'pharmacy_order_id');
            $table->dropForeign(['patient_pharmacy_id']);
            $table->dropColumn('patient_pharmacy_id');
        });
    }
};