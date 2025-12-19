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
        Schema::table('service_providers', function($table) {
            $table->double('service_provider_vat')->dafault(16);
            $table->double('service_provider_excise')->dafault(10);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_providers', function($table) {
            $table->dropColumn('service_provider_vat');
            $table->dropColumn('service_provider_excise');
        });
    }
};
