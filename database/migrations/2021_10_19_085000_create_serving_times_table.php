<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServingTimesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serving_times', function (Blueprint $table) {
            $table->id();
            $table->integer('token_entry_id');
            $table->integer('agent_id')->nullable();
            $table->integer('service_point_id');
            $table->integer('status')->default(1)->comment('0=complete, 1=incomplete');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('serving_times');
    }
}
