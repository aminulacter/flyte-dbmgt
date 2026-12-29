<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTokenEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('token_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('vehicle_number')->nullable();
            $table->string('flow');
            $table->integer('issue_type_id');
            $table->integer('reception_id');
            $table->integer('service_point_id');
            $table->integer('claim')->default(1)->comment('0=yes, 1=no');
            $table->integer('status')->default(2)->comment('0=complete, 1=incomplete, 2=pending');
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
        Schema::dropIfExists('token_entries');
    }
}
