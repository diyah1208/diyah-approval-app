<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbMasterItemsTable extends Migration
{
    public function up()
    {
        Schema::create('tb_master_items', function (Blueprint $table) {
            $table->bigIncrements('mi_id');
            $table->string('mi_kode_barang')->unique();
            $table->string('mi_nama_barang');
            $table->integer('mi_qty')->default(0);
            $table->decimal('mi_harga', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_master_items');
    }
}
