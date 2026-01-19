<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('cases')) {
            return; // table already exists, skip creating
        }

        Schema::create('cases', function (Blueprint $table) {
            $table->string('id')->primary(); // case-000001
            $table->string('external_ref')->unique();
            $table->string('status');
            $table->string('priority');
            $table->timestamp('arrival_ts')->nullable();
            $table->string('checkpoint_id');
            $table->string('origin_country', 3);
            $table->string('destination_country', 3);
            $table->json('risk_flags')->nullable();
            
            // Relationships
            $table->string('declarant_id');
            $table->string('consignee_id');
            $table->string('vehicle_id');
            $table->string('assigned_to')->nullable();
        
            $table->foreign('declarant_id')->references('id')->on('parties');
            $table->foreign('consignee_id')->references('id')->on('parties');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('assigned_to')->references('id')->on('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
