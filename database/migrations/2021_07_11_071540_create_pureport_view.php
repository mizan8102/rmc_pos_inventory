<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePureportView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW pureport 
            AS
            SELECT `pid`,SUM(`quant`) AS `puQuant`,  AVG(`purchases`.`m_price`) AS `price`,  SUM(`purchases`.`pu_price` * `purchases`.`quant`) AS `puPrice` FROM `purchases` 
            GROUP BY `pid`;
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
