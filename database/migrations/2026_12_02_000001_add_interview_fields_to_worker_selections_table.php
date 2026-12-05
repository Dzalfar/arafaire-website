<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('worker_selections')) {
            return;
        }

        DB::statement("ALTER TABLE `worker_selections` MODIFY `status` ENUM('pending','interview_requested','interview_scheduled','processed','cancelled') NOT NULL DEFAULT 'pending'");

        Schema::table('worker_selections', function (Blueprint $table) {
            if (!Schema::hasColumn('worker_selections', 'preferred_date')) {
                $table->date('preferred_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('worker_selections', 'preferred_time')) {
                $table->string('preferred_time', 40)->nullable()->after('preferred_date');
            }
            if (!Schema::hasColumn('worker_selections', 'interview_method')) {
                $table->string('interview_method', 40)->nullable()->after('preferred_time');
            }
            if (!Schema::hasColumn('worker_selections', 'client_notes')) {
                $table->text('client_notes')->nullable()->after('interview_method');
            }
            if (!Schema::hasColumn('worker_selections', 'scheduled_at')) {
                $table->dateTime('scheduled_at')->nullable()->after('client_notes');
            }
            if (!Schema::hasColumn('worker_selections', 'interview_link')) {
                $table->string('interview_link', 500)->nullable()->after('scheduled_at');
            }
            if (!Schema::hasColumn('worker_selections', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('interview_link');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('worker_selections')) {
            return;
        }

        Schema::table('worker_selections', function (Blueprint $table) {
            $cols = ['preferred_date', 'preferred_time', 'interview_method', 'client_notes', 'scheduled_at', 'interview_link', 'admin_notes'];
            $existing = array_filter($cols, fn ($c) => Schema::hasColumn('worker_selections', $c));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });

        DB::table('worker_selections')
            ->whereIn('status', ['interview_requested', 'interview_scheduled'])
            ->update(['status' => 'pending']);

        DB::statement("ALTER TABLE `worker_selections` MODIFY `status` ENUM('pending','processed','cancelled') NOT NULL DEFAULT 'pending'");
    }
};
