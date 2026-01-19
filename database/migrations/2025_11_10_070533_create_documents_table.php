<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    Schema::create('documents', function (Blueprint $table) {
        $table->string('id')->primary(); // matches "doc-000001"
        $table->string('case_id');
        $table->string('filename');
        $table->string('mime_type');
        $table->string('category');
        $table->integer('pages');
        $table->string('uploaded_by');
    
        $table->foreign('case_id')->references('id')->on('cases')->onDelete('cascade');
        $table->foreign('uploaded_by')->references('id')->on('users');
        $table->timestamps();
    });
}

public function down()
{
Schema::dropIfExists('documents');
}
};