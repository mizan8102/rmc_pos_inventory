<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurdipoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW purdipo 
            AS
            SELECT `purchases`.`dipo`,`purchases`.`pid`,SUM(`purchases`.`quant`) AS `pQuant` FROM `purchases` GROUP BY 
            `purchases`.`dipo`,`purchases`.`pid`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::dropIfExists('purdipo_view');
    }
}
