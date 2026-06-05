<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmptargetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emptargets', function (Blueprint $table) {
            $table->id();

            $table->string('emp_id');
            $table->string('date')->nullable();
            $table->string('month');
            $table->string('wprice');
            $table->string('wtotal');
            $table->string('wqty');
            $table->string('rprice');
            $table->string('rtotal');
            $table->string('rqty');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emptargets');
    }
}
