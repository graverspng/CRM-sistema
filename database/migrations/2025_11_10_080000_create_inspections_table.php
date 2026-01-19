<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    Schema::create('inspections', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->string('case_id');
        $table->string('type');
        $table->string('requested_by');
        $table->timestamp('start_ts')->nullable();
        $table->string('location');
        $table->json('checks')->nullable(); // Stores the nested results array
    
        $table->foreign('case_id')->references('id')->on('cases')->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
Schema::dropIfExists('inspections');
}
};