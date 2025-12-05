<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbApprovalPathsTable extends Migration
{
    public function up()
    {
        Schema::create('tb_approval_paths', function (Blueprint $table) {
            $table->bigIncrements('ap_id');
            $table->string('ap_rt_code'); // logical FK to tb_request_types.rt_code
            $table->unsignedTinyInteger('ap_step'); // 1,2,3..
            $table->string('ap_role'); // leader / spv / manager
            $table->timestamps();

            $table->index(['ap_rt_code','ap_step']);
            // optional FK if you want to enforce referential integrity:
            // $table->foreign('ap_rt_code')->references('rt_code')->on('tb_request_types')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_approval_paths');
    }
}
