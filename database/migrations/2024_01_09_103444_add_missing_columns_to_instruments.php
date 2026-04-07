<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToInstruments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('instruments', function (Blueprint $table) {
            $table->decimal('delta_price', 10, 2)->nullable();
            $table->decimal('deltaPricePercent', 6, 2)->nullable();
            $table->decimal('average_volume', 8, 2)->nullable();
            $table->decimal('revenue', 18, 2)->nullable();
            $table->decimal('peRatio', 6, 2)->nullable();
            $table->decimal('performance_history_high', 10, 2)->nullable();
            $table->decimal('performance_history_low', 10, 2)->nullable();
            $table->decimal('performance_history_open', 10, 2)->nullable();
            $table->decimal('performance_history_previous_close', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('instruments', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn('delta_price');
            $table->dropColumn('deltaPricePercent');
            $table->dropColumn('average_volume');
            $table->dropColumn('revenue');
            $table->dropColumn('peRatio');
            $table->dropColumn('performance_history_high');
            $table->dropColumn('performance_history_low');
            $table->dropColumn('performance_history_open');
            $table->dropColumn('performance_history_previous_close');
        });
    }
}
