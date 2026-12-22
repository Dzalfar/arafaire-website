<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pekerja') && !Schema::hasColumn('pekerja', 'skills')) {
            Schema::table('pekerja', function (Blueprint $table) {
                $table->text('skills')->nullable()->after('work_preferences');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pekerja') && Schema::hasColumn('pekerja', 'skills')) {
            Schema::table('pekerja', function (Blueprint $table) {
                $table->dropColumn('skills');
            });
        }
    }
};
