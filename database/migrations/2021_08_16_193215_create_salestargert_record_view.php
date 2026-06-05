<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalestargertRecordView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW salestargetrecord 
            AS
            SELECT `employee_targets`.`emp_id`,`employee_targets`.`pid`,`employee_targets`.`month`,`employee_targets`.`qty` AS `tQuant`,`quantity` AS `sQuant`,`sales`.`created_at` 
            FROM `employee_targets` LEFT JOIN `sales` ON `employee_targets`.`emp_id`
            = `sales`.`emp_id` AND `employee_targets`.`pid`=`sales`.`pid`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
    }
}
