<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTokenEntryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('token_entries', function (Blueprint $table) {
            $table->string('token_number')->after('id');
            $table->integer('agent_id')->nullable()->after('reception_id');
            $table->integer('counter_id')->nullable()->after('service_point_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('token_entries');
    }
}
