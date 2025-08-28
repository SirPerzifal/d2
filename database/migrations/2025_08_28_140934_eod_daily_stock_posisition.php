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
        Schema::create('eod_daily_stock_posisition', function (Blueprint $table) {
            $table->id();
            $table->date('date_time_stock');
            $table->string('beginning_total_cpko');
            $table->string('beginning_total_cpkol');
            $table->string('receipt_cpko');
            $table->string('receipt_cpkol');
            $table->string('receipt_vessel_or_port');
            $table->string('cpko_consumption_eob_1');
            $table->string('cpko_consumption_eob_2');
            $table->string('cpko_consumption_eob_3');
            $table->string('cpkol_consumption_eob_1');
            $table->string('cpkol_consumption_eob_2');
            $table->string('cpkol_consumption_eob_3');
            $table->string('ending_total_cpko');
            $table->string('ending_total_cpkol');
            $table->integer('no_of_days_cpko');
            $table->integer('no_of_days_cpkol');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
