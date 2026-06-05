<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('phone');
            $table->string('address');
            $table->string('designation');
            $table->integer('salary');
            $table->string('joining');
            $table->string('zone');
            $table->string('status')->default('1');

            $table->string('image');  
            $table->string('eid');
            $table->string('permanent')->nullable();
            $table->string('description')->nullable();
            $table->string('nid');
            $table->string('email')->nullable();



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
        Schema::dropIfExists('employees');
    }
}
