<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Support\\Facades\\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Remove the two full unique indexes created by earlier migrations.
        DB::statement('DROP INDEX IF EXISTS appointments_doctor_id_appointment_date_start_time_unique');
        DB::statement('DROP INDEX IF EXISTS unique_doctor_time_slot');

        // Only active, non-deleted appointments reserve a doctor's time slot.
        DB::statement("
            CREATE UNIQUE INDEX appointments_active_slot_unique
            ON appointments (doctor_id, appointment_date, start_time)
            WHERE status IN ('pending', 'completed')
              AND deleted_at IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS appointments_active_slot_unique');

        // Restore the indexes created by the original migrations.
        DB::statement("
            CREATE UNIQUE INDEX appointments_doctor_id_appointment_date_start_time_unique
            ON appointments (doctor_id, appointment_date, start_time)
        ");
        DB::statement("
            CREATE UNIQUE INDEX unique_doctor_time_slot
            ON appointments (doctor_id, appointment_date, start_time)
        ");
    }
};
