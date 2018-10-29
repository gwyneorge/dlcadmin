<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLiftParamChangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lift_param_changes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('parameter_type', 100);
            $table->string('value', 1000);
            $table->string('from_ip', 16);
            $table->timestamp('registered_at')->useCurrent();
            $table->boolean('executed');
            $table->timestamp('executed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lift_param_changes');
    }
}
