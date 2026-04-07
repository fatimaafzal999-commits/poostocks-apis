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
        Schema::table('instruments', function (Blueprint $table) {
            $table->string('security')->nullable();
            $table->string('gics_sector')->nullable();
            $table->string('gics_sub_industry')->nullable();
            $table->string('hq_location')->nullable();
            $table->string('cik')->nullable();
            $table->string('founded')->nullable();
            $table->string('date_added')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instruments', function (Blueprint $table) {
            $table->dropColumn(['security', 'gics_sector', 'gics_sub_industry', 'hq_location', 'cik', 'founded', 'date_added']);
        });
    }
};
