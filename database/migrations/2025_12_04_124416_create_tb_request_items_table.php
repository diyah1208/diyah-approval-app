<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbRequestItemsTable extends Migration
{
    public function up()
    {
        Schema::create('tb_request_items', function (Blueprint $table) {
            $table->bigIncrements('ritem_id');
            $table->unsignedBigInteger('ritem_req_id'); // FK -> tb_request.req_id
            $table->unsignedBigInteger('ritem_master_item_id')->nullable(); // FK -> tb_master_items.mi_id
            $table->string('ritem_description')->nullable();
            $table->integer('ritem_qty')->default(1);
            $table->decimal('ritem_price', 15, 2)->default(0); // snapshot price
            $table->decimal('ritem_subtotal', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('ritem_req_id')->references('req_id')->on('tb_request')->onDelete('cascade');
            // optional FK to master items if exist
            $table->foreign('ritem_master_item_id')->references('mi_id')->on('tb_master_items')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('tb_request_items', function (Blueprint $table) {
            $table->dropForeign(['ritem_req_id']);
            $table->dropForeign(['ritem_master_item_id']);
        });
        Schema::dropIfExists('tb_request_items');
    }
}
