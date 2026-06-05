<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pur_accounts', function (Blueprint $table) {
            $table->id();

            $table->string('voucher_no');
            $table->string('chalan');
            $table->string('sup_id');
            $table->string('date');
            $table->string('subtotal');
            $table->string('discount');
            $table->string('total');
            $table->string('paid');
            $table->string('due');
            $table->string('event');
            $table->string('totalPro')->nullable();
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
        Schema::dropIfExists('pur_accounts');
    }
}
