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
        Schema::create('service_providers', function (Blueprint $table) {
            $table->increments('service_provider_id');
            $table->string('service_provider_name');
            $table->string('service_provider_channel')->unique();
            $table->longText('service_provider_icon')->nullable();
            $table->time('service_provider_peak_start');
            $table->time('service_provider_peak_end');
            $table->time('service_provider_offpeak_start');
            $table->time('service_provider_offpeak_end');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_providers');
    }
};
