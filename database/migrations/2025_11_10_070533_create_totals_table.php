<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('totals', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->unsignedBigInteger('count')->default(0); // Ensure this column exists
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

public function down()
{
Schema::dropIfExists('totals');
}
};