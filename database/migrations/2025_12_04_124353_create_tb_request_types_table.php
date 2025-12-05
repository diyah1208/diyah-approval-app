<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbRequestTypesTable extends Migration
{
    public function up()
    {
        Schema::create('tb_request_types', function (Blueprint $table) {
            $table->bigIncrements('rt_id');
            $table->string('rt_code')->unique(); // contoh: barang_kecil
            $table->string('rt_name');
            $table->text('rt_desc')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_request_types');
    }
}
