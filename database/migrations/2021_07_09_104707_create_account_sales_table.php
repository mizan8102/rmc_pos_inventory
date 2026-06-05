<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_sales', function (Blueprint $table) {
            $table->id();

            $table->string('bill_no');
            $table->string('cus_id');
            $table->string('date');
            $table->string('month');
            $table->string('subtotal');
            $table->string('discount');
            $table->string('total');
            $table->string('delivery');
            $table->string('paid');
            $table->string('due');
            $table->string('event');
            $table->string('totalPro')->nullable();


            $table->string('engineer')->nullable();
            $table->string('employee');
            $table->string('creator_role')->nullable();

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
        Schema::dropIfExists('account_sales');
    }
}
