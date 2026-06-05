<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarningstockView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW warningstockrecord 
            AS
            SELECT `warnigngstocks`.`pid`,`warnigngstocks`.`stock` AS `targetStock`, 
            `stock`.`stock`,`stock`.`stock`-`warnigngstocks`.`stock` AS `miss` FROM `warnigngstocks` LEFT JOIN `stock`
            ON `warnigngstocks`.`pid` = `stock`.`pid`;
        ");
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::dropIfExists('warningstock_view');
    }
}
