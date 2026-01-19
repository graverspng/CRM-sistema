<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            if (!Schema::hasColumn('inspections', 'status')) {
                $table->string('status')->default('pending')->after('checks');
            }
            if (!Schema::hasColumn('inspections', 'inspector_id')) {
                $table->string('inspector_id')->nullable()->after('status');
                $table->foreign('inspector_id')->references('id')->on('users');
            }
            if (!Schema::hasColumn('inspections', 'decision')) {
                $table->string('decision')->nullable()->after('inspector_id');
            }
            if (!Schema::hasColumn('inspections', 'decision_reason')) {
                $table->text('decision_reason')->nullable()->after('decision');
            }
            if (!Schema::hasColumn('inspections', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('decision_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            if (Schema::hasColumn('inspections', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
            if (Schema::hasColumn('inspections', 'decision_reason')) {
                $table->dropColumn('decision_reason');
            }
            if (Schema::hasColumn('inspections', 'decision')) {
                $table->dropColumn('decision');
            }
            if (Schema::hasColumn('inspections', 'inspector_id')) {
                $table->dropForeign(['inspector_id']);
                $table->dropColumn('inspector_id');
            }
            if (Schema::hasColumn('inspections', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
