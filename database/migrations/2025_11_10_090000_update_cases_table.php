<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            if (!Schema::hasColumn('cases', 'summary')) {
                $table->text('summary')->nullable()->after('status');
            }
            if (!Schema::hasColumn('cases', 'risk_score')) {
                $table->unsignedInteger('risk_score')->default(0)->after('risk_flags');
            }
            if (!Schema::hasColumn('cases', 'risk_level')) {
                $table->string('risk_level', 16)->default('low')->after('risk_score');
            }
            if (!Schema::hasColumn('cases', 'risk_last_calculated_at')) {
                $table->timestamp('risk_last_calculated_at')->nullable()->after('risk_level');
            }
            if (!Schema::hasColumn('cases', 'metadata')) {
                $table->json('metadata')->nullable()->after('assigned_to');
            }
            if (!Schema::hasColumn('cases', 'closed_at')) {
                $table->timestamp('closed_at')->nullable()->after('metadata');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            if (Schema::hasColumn('cases', 'summary')) {
                $table->dropColumn('summary');
            }
            if (Schema::hasColumn('cases', 'risk_score')) {
                $table->dropColumn('risk_score');
            }
            if (Schema::hasColumn('cases', 'risk_level')) {
                $table->dropColumn('risk_level');
            }
            if (Schema::hasColumn('cases', 'risk_last_calculated_at')) {
                $table->dropColumn('risk_last_calculated_at');
            }
            if (Schema::hasColumn('cases', 'metadata')) {
                $table->dropColumn('metadata');
            }
            if (Schema::hasColumn('cases', 'closed_at')) {
                $table->dropColumn('closed_at');
            }
        });
    }
};
