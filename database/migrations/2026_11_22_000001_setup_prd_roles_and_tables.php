<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update admins.level -> ('owner', 'admin_brunei', 'admin_indonesia') & hapus operational_manager
        DB::statement("ALTER TABLE `admins` MODIFY `level` ENUM('super_admin','operational_manager','admin','owner','admin_brunei','admin_indonesia') NOT NULL DEFAULT 'admin_brunei'");
        DB::table('admins')->where('level', 'operational_manager')->delete();
        DB::table('admins')->where('level', 'super_admin')->update(['level' => 'owner']);
        DB::table('admins')->where('level', 'admin')->update(['level' => 'admin_brunei']);
        DB::statement("ALTER TABLE `admins` MODIFY `level` ENUM('owner','admin_brunei','admin_indonesia') NOT NULL DEFAULT 'admin_brunei'");

        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('level');
            }
            if (!Schema::hasColumn('admins', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
        });

        // 2. Update users table for Client Portal accounts
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 100)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('client')->after('password');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
        });

        // 3. Countries table
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('iso_code', 10)->unique();
                $table->string('flag_path')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. Biodata Links (per country token)
        if (!Schema::hasTable('biodata_links')) {
            Schema::create('biodata_links', function (Blueprint $table) {
                $table->id();
                $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
                $table->string('token', 64)->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamp('expires_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->unsignedInteger('submissions_count')->default(0);
                $table->timestamps();
            });
        }

        // 5. Alter pekerja table for multi-country, ownership, soft deletes & drop pdf_template
        Schema::table('pekerja', function (Blueprint $table) {
            if (Schema::hasColumn('pekerja', 'pdf_template')) {
                $table->dropColumn('pdf_template');
            }
            if (!Schema::hasColumn('pekerja', 'country_id')) {
                $table->foreignId('country_id')->nullable()->after('lowongan_id')->constrained('countries')->nullOnDelete();
            }
            if (!Schema::hasColumn('pekerja', 'source')) {
                $table->string('source', 30)->default('admin')->after('country_id');
            }
            if (!Schema::hasColumn('pekerja', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('source');
            }
            if (!Schema::hasColumn('pekerja', 'biodata_link_id')) {
                $table->foreignId('biodata_link_id')->nullable()->after('created_by')->constrained('biodata_links')->nullOnDelete();
            }
            if (!Schema::hasColumn('pekerja', 'pdf_path')) {
                $table->string('pdf_path')->nullable()->after('foto_sim');
            }
            if (!Schema::hasColumn('pekerja', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // 6. Client Enquiries
        if (!Schema::hasTable('client_enquiries')) {
            Schema::create('client_enquiries', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('phone', 40);
                $table->string('need_type', 80)->default('Domestic Helper');
                $table->text('note')->nullable();
                $table->string('status', 30)->default('new'); // new|confirmed|selected|hired|expired|cancelled
                $table->unsignedBigInteger('handled_by')->nullable();
                $table->timestamp('confirmed_at')->nullable();
                $table->timestamps();
            });
        }

        // 7. Client Accounts (3-day validity from first login)
        if (!Schema::hasTable('client_accounts')) {
            Schema::create('client_accounts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('enquiry_id')->nullable()->constrained('client_enquiries')->nullOnDelete();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('status', 30)->default('active'); // active|hired|expired|deleted
                $table->unsignedInteger('valid_days')->default(3);
                $table->timestamp('first_login_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('last_login_at')->nullable();
                $table->timestamps();
            });
        }

        // 8. Worker Selections (max 4 per client_account)
        if (!Schema::hasTable('worker_selections')) {
            Schema::create('worker_selections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('client_account_id')->constrained('client_accounts')->onDelete('cascade');
                $table->foreignId('pekerja_id')->constrained('pekerja')->onDelete('cascade');
                $table->string('status', 30)->default('pending'); // pending|processed|cancelled
                $table->timestamps();
                $table->unique(['client_account_id', 'pekerja_id']);
            });
        }

        // 9. WA Settings (single row)
        if (!Schema::hasTable('wa_settings')) {
            Schema::create('wa_settings', function (Blueprint $table) {
                $table->id();
                $table->string('brunei_admin_number', 40)->default('6738927926');
                $table->text('enquiry_template')->nullable();
                $table->text('account_template')->nullable();
                $table->text('selection_template')->nullable();
                $table->unsignedInteger('account_valid_days')->default(3);
                $table->timestamps();
            });
        }

        // 10. Activity Logs
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->string('actor_type', 30)->nullable(); // admin|client|system
                $table->unsignedBigInteger('actor_id')->nullable();
                $table->string('action', 100);
                $table->string('subject_type', 100)->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->json('meta')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        // 11. Standard Laravel notifications table
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('wa_settings');
        Schema::dropIfExists('worker_selections');
        Schema::dropIfExists('client_accounts');
        Schema::dropIfExists('client_enquiries');
        Schema::dropIfExists('biodata_links');
        Schema::dropIfExists('countries');
    }
};
