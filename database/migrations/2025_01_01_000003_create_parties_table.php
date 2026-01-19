<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    Schema::create('parties', function (Blueprint $table) {
        $table->string('id')->primary(); // matches "pty-000001"
        $table->string('type'); // "person" or "company"
        $table->string('name');
        $table->string('reg_code')->nullable();
        $table->string('vat')->nullable();
        $table->string('country', 2);
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->timestamps();
    });
}

public function down()
{
Schema::dropIfExists('parties');
}
};