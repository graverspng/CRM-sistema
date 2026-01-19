<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    Schema::create('vehicles', function (Blueprint $table) {
        $table->string('id')->primary(); // matches "veh-000001"
        $table->string('plate_no')->index();
        $table->string('country', 2);
        $table->string('make');
        $table->string('model');
        $table->string('vin')->unique();
        $table->timestamps();
    });
}

public function down()
{
Schema::dropIfExists('vehicles');
}
};