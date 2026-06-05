<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaledipoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE VIEW saledipo 
            AS
            SELECT `sales`.`dipo`,`sales`.`pid`,SUM(`sales`.`quantity`) AS `sQuant` FROM `sales` GROUP BY 
`sales`.`dipo`,`sales`.`pid`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::dropIfExists('saledipo_view');
    }
}
