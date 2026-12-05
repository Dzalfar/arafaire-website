<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('super_admin', 'operational_manager', 'talent_divission', 'admin', 'owner') NOT NULL DEFAULT 'admin'");
        DB::table('admins')->where('level', 'owner')->update(['level' => 'super_admin']);
        DB::table('admins')->where('level', 'talent_divission')->update(['level' => 'admin']);
        DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('super_admin', 'operational_manager', 'admin') NOT NULL DEFAULT 'admin'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('super_admin', 'operational_manager', 'talent_divission', 'admin', 'owner') NOT NULL DEFAULT 'admin'");
        DB::table('admins')->where('level', 'super_admin')->update(['level' => 'owner']);
        DB::statement("ALTER TABLE admins MODIFY COLUMN level ENUM('operational_manager', 'talent_divission', 'admin', 'owner') NOT NULL DEFAULT 'admin'");
    }
};

