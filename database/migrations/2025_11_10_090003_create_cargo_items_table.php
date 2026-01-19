<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cargo_items', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('case_id');
            $table->string('hs_code', 10);
            $table->string('description')->nullable();
            $table->decimal('weight_kg', 10, 2)->nullable();
            $table->decimal('value_amount', 12, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('unit')->nullable();
            $table->char('origin_country', 3)->nullable();
            $table->timestamps();

            $table->index('case_id');
            $table->index('hs_code');
            $table->foreign('case_id')->references('id')->on('cases')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargo_items');
    }
};
