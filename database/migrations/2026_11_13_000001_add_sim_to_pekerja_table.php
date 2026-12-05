<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pekerja', function (Blueprint $table) {
            if (!Schema::hasColumn('pekerja', 'sim')) {
                $table->json('sim')->nullable()->after('work_preferences');
            }
            if (!Schema::hasColumn('pekerja', 'foto_sim')) {
                $table->string('foto_sim')->nullable()->after('foto_passport');
            }
        });
    }

    public function down()
    {
        Schema::table('pekerja', function (Blueprint $table) {
            if (Schema::hasColumn('pekerja', 'sim')) {
                $table->dropColumn('sim');
            }
            if (Schema::hasColumn('pekerja', 'foto_sim')) {
                $table->dropColumn('foto_sim');
            }
        });
    }
};

