<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pekerja_documents')) {
            Schema::create('pekerja_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pekerja_id')->constrained('pekerja')->cascadeOnDelete();
                $table->string('category', 30)->default('other'); // ktp, passport, sim, other
                $table->string('title', 150);
                $table->string('file_path', 255);
                $table->string('original_name', 255)->nullable();
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamps();

                $table->index(['pekerja_id', 'category']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pekerja_documents');
    }
};
