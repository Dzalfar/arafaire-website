<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('work_preferences')) {
            Schema::create('work_preferences', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            $now = now();
            $defaults = [
                'Driver',
                'Cooking',
                'Taking Care of Aged',
                'General Housework',
                'Baby Sitter / Taking Care of Children',
                'Waiters',
            ];

            foreach ($defaults as $idx => $name) {
                DB::table('work_preferences')->insert([
                    'name' => $name,
                    'sort_order' => $idx + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Normalize legacy bilingual work_preferences values in existing pekerja records
        if (Schema::hasTable('pekerja') && Schema::hasColumn('pekerja', 'work_preferences')) {
            $legacyMap = [
                'Cooking / Memasak' => 'Cooking',
                'Taking Care of Aged / Menjaga Orang Tua' => 'Taking Care of Aged',
                'General Housework / Kerja Rumah' => 'General Housework',
            ];

            DB::table('pekerja')
                ->whereNotNull('work_preferences')
                ->select('id', 'work_preferences')
                ->orderBy('id')
                ->chunk(100, function ($rows) use ($legacyMap) {
                    foreach ($rows as $row) {
                        $prefs = json_decode($row->work_preferences, true);
                        if (!is_array($prefs)) {
                            continue;
                        }
                        $changed = false;
                        $normalized = [];
                        foreach ($prefs as $item) {
                            $mapped = $legacyMap[$item] ?? $item;
                            if ($mapped !== $item) {
                                $changed = true;
                            }
                            if (!in_array($mapped, $normalized, true)) {
                                $normalized[] = $mapped;
                            }
                        }
                        if ($changed) {
                            DB::table('pekerja')
                                ->where('id', $row->id)
                                ->update(['work_preferences' => json_encode($normalized)]);
                        }
                    }
                });
        }
    }

    public function down()
    {
        Schema::dropIfExists('work_preferences');
    }
};
