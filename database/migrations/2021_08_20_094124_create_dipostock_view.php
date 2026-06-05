<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDipostockView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW dipostock 
            AS
            SELECT `purdipo`.`dipo`,`purdipo`.`pid`,`purdipo`.`pQuant`,`saledipo`.`sQuant`,`purdipo`.`pQuant`-`saledipo`.`sQuant` AS `stock`
            FROM `purdipo` LEFT JOIN `saledipo` ON `purdipo`.`dipo`= `saledipo`.`dipo` AND `purdipo`.`pid` = `saledipo`.`pid`
            GROUP BY `purdipo`.`dipo`,`purdipo`.`pid`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //phpSchema::dropIfExists('dipostock_view');
    }
}
