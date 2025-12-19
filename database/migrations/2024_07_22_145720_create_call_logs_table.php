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
        Schema::create('call_logs', function (Blueprint $table) {
            $table->increments('log_id');
            $table->dateTime('log_call_date');
            $table->string('log_src_number');
            $table->string('log_dest_number');
            $table->string('log_dest_channel');
            $table->double('log_billsec');
            $table->double('log_account_code');
            $table->double('log_unique_id')->unique();
            $table->timestamp('log_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('call_logs');
    }
};
