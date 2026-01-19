<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'original_name')) {
                $table->string('original_name')->nullable()->after('filename');
            }
            if (!Schema::hasColumn('documents', 'storage_path')) {
                $table->string('storage_path')->nullable()->after('original_name');
            }
            if (!Schema::hasColumn('documents', 'size')) {
                $table->unsignedBigInteger('size')->nullable()->after('pages');
            }
            if (!Schema::hasColumn('documents', 'meta')) {
                $table->json('meta')->nullable()->after('size');
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'meta')) {
                $table->dropColumn('meta');
            }
            if (Schema::hasColumn('documents', 'size')) {
                $table->dropColumn('size');
            }
            if (Schema::hasColumn('documents', 'storage_path')) {
                $table->dropColumn('storage_path');
            }
            if (Schema::hasColumn('documents', 'original_name')) {
                $table->dropColumn('original_name');
            }
        });
    }
};
