<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_id');      
            $table->string('chalan');     
            $table->string('sup_id');
            $table->string('date');
            $table->string('pid');
            $table->string('pu_price');
            $table->string('a_price');
            $table->string('m_price');
            $table->string('quant');
            $table->string('expire_date');
            $table->string('ref_id');
            $table->string('dipo');
 
            $table->string('updated_at');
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
        Schema::dropIfExists('purchases');
    }
}
