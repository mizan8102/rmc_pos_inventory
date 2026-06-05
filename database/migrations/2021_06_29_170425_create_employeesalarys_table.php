<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesalarysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employeesalarys', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id');
            $table->string('invoice');
            $table->string('month');
            $table->string('date');
            $table->string('paid_salary');
            $table->string('catagory');
            $table->string('event');
            $table->string('details');
            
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
        Schema::dropIfExists('employeesalarys');
    }
}
