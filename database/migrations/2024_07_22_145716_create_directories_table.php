<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('directories', function (Blueprint $table) {
            $table->increments('directory_id');
            $table->string('directory_name');
            $table->integer('directory_department_key')->unsigned();
            $table->foreign('directory_department_key')->references('department_id')->on('departments');
            $table->string('directory_extension');
            $table->unique(['directory_name','directory_department_key','directory_extension'], 'unq_directory_entry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('directories');
    }
};
