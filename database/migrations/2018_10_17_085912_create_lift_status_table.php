<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLiftStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lift_status', function (Blueprint $table) {
            $table->string('input_output', 1000);
            $table->string('error', 500);
            $table->string('main_params', 500);
            $table->string('auxilary_params', 500);
            $table->string('time_params', 500);
            $table->string('input_params', 500);
            $table->string('output_params', 500);
            $table->timestamp('last_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lift_status');
    }
}
