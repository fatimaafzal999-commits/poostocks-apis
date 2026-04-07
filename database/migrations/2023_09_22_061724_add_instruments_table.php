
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
        Schema::create('instruments', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('symbol');
            $table->string('company_name')->nullable();
            $table->string('icon')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('volume');
            $table->decimal('market_cap', 18, 2);
            $table->decimal('52_week_high', 10, 2);
            $table->decimal('52_week_low', 10, 2);
            $table->decimal('earnings_per_share_eps', 6, 2);
            $table->string('sector')->nullable();
            $table->date('date_updated');
            $table->string('exchange')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instruments');
    }
};
