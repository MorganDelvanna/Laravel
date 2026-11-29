<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('applicants') || !Schema::hasColumn('applicants', 'data')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `applicants` MODIFY `data` LONGTEXT NOT NULL');
        }
    }

    public function down(): void
    {
        // Keep the expanded column; shrinking it could truncate applicant records.
    }
};
