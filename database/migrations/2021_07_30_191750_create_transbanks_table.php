<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransbanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transbanks', function (Blueprint $table) {
            $table->id();
            $table->string('date');
            $table->string('amount');
            $table->string('status');
            $table->string('event');
            $table->string('bank');
            $table->string('ac_num')->nullable();
            $table->string('cheque')->nullable();
            
            $table->string('details');
            $table->string('debit')->default(0);
            $table->string('credit')->default(0);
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
        Schema::dropIfExists('transbanks');
    }
}
