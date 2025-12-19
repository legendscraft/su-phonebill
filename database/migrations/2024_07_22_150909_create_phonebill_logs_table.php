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
        Schema::create('phonebill_logs', function (Blueprint $table) {
            $table->increments('phonebill_log_id');
            $table->unsignedBigInteger('phonebill_log_user')->unsigned();
            $table->foreign('phonebill_log_user')->references('id')->on('users');
            $table->dateTime('phonebill_log_calldate');
            $table->string('phonebill_log_src');
            $table->string('phonebill_log_dst');
            $table->integer('phonebill_log_provider')->unsigned();
            $table->foreign('phonebill_log_provider')->references('service_provider_id')->on('service_providers');
            $table->double('phonebill_log_duration');
            $table->double('phonebill_log_cost');
            $table->string('phonebill_log_account');
            $table->integer('phonebill_log_country')->unsigned();
            $table->foreign('phonebill_log_country')->references('country_id')->on('countries');
            $table->integer('phonebill_log_departmet')->unsigned();
            $table->foreign('phonebill_log_departmet')->references('department_id')->on('departments');
            $table->string('phonebill_log_unique_id');
            $table->string('phonebill_log_local_or_intl');
            $table->timestamp('log_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phonebill_logs');
    }
};
