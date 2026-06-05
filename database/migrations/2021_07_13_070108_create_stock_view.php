<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW stock 
            AS
            SELECT `pureport`.`pid`,`pureport`.`puQuant`,`salesreport`.`squant`,SUM(`pureport`.`puQuant`-`salesreport`.`squant`)
            AS `stock`,SUM(`pureport`.`puPrice`) AS`totalPur`,`price`,
            SUM(`salesreport`.`total`) AS `totalSales` 
             FROM `pureport`
            LEFT JOIN `salesreport` ON `pureport`.`pid` =`salesreport`.`pid` GROUP BY `pureport`.`pid`;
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
