<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `pekerja` MODIFY `phone` VARCHAR(150) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `anak_ke` VARCHAR(50) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_pasangan` VARCHAR(50) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_ayah` VARCHAR(50) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_ibu` VARCHAR(50) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `pekerja` MODIFY `phone` VARCHAR(30) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `anak_ke` VARCHAR(20) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_pasangan` VARCHAR(20) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_ayah` VARCHAR(20) NULL");
        DB::statement("ALTER TABLE `pekerja` MODIFY `umur_ibu` VARCHAR(20) NULL");
    }
};

