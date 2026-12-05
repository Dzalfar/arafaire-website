<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('admins')) {
            DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('operational_manager', 'talent_divission', 'admin', 'owner') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('admins')) {
            DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('operational_manager', 'talent_manager', 'admin', 'owner') NOT NULL");
        }
    }
};
