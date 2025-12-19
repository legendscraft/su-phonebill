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
        Schema::create('calling_rates', function (Blueprint $table) {
            $table->increments('calling_rate_id');
            $table->integer('calling_rate_country_key')->unsigned();
            $table->foreign('calling_rate_country_key')->references('country_id')->on('countries');
            $table->integer('calling_rate_provider_key')->unsigned();
            $table->foreign('calling_rate_provider_key')->references('service_provider_id')->on('service_providers');
            $table->double('calling_rate_peak')->default(0);
            $table->double('calling_rate_offpeak')->default(0);
            $table->unique(['calling_rate_provider_key','calling_rate_country_key'], 'unq_country_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calling_rates');
    }
};
