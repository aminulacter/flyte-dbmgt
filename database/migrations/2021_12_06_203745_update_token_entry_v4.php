<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTokenEntryV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('token_entries', function (Blueprint $table) {
            $table->longText('s_agent')->nullable()->after('retailer_point_id');
            $table->longText('v_agent')->nullable()->after('s_agent');
            $table->string('v_agent_id')->nullable()->after('v_agent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
