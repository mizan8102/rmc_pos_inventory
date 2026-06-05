<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmptargetshowView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW emptargetshow 
            AS
            SELECT `emptargets`.`emp_id`,`emptargets`.`month`,`emptargets`.`wqty`,`emptargets`.`rqty`,
            (`emptargets`.`wqty`+`emptargets`.`rqty`) AS `totalqty`,(`emptargets`.`rtotal`+`emptargets`.`wtotal`) AS `totalamount`,
            `sales`.`price` AS `sprice`,SUM(`sales`.`quantity`) AS `squant`,(SUM(`sales`.`quantity`)*`sales`.`price`) AS `stotalamount`,
            (`emptargets`.`wqty`+`emptargets`.`rqty`)-SUM(`sales`.`quantity`) AS `gapQty`
            FROM `emptargets` LEFT JOIN `sales`
            ON `emptargets`.`emp_id` = `sales`.`emp_id` AND `emptargets`.`month` = `sales`.`month`
            GROUP BY `emptargets`.`month`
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
