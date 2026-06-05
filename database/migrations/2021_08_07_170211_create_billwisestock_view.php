<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillwisestockView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        \DB::statement("
            CREATE VIEW billwisestock 
            AS
            SELECT `voucher_id`,`quant` AS `puQuant`,`purchases`.`pid`,`sales`.`ref_id`,SUM(`quantity`) AS `sQuant`,
            `a_price`,`m_price`,`purchases`.`dipo`,
           `quant`-SUM(`quantity`) AS `stock` FROM `purchases`
           LEFT JOIN `sales` ON `purchases`.`voucher_id` = `sales`.`ref_id` AND `purchases`.`pid` = `sales`.`pid`
           GROUP BY `purchases`.`pid`,`purchases`.`voucher_id`;
        ");
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::dropIfExists('stock_view');
    }
}
