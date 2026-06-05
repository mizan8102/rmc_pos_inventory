<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuplierduesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suplierdues', function (Blueprint $table) {
            $table->id();

            $table->string('sup_id');
            $table->string('voucher_id');
            $table->string('status');

            $table->string('date');
            $table->string('invoice');

            $table->string('event');
            $table->string('paid')->default(0);
            $table->string('due')->default(0);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('suplierdues');
    }
}
