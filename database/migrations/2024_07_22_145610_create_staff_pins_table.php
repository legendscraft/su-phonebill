<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_pins', function (Blueprint $table) {
            $table->bigIncrements('staff_pin_id');
            $table->unsignedBigInteger('staff_key')->unsigned();
            $table->foreign('staff_key')->references('id')->on('users');
            $table->string('staff_pin')->unique();
            $table->boolean('staff_pin_active')->default(true);
            $table->timestamp('staff_pin_last_update')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_pins');
    }
};
