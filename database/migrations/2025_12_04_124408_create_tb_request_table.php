<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbRequestTable extends Migration
{
    public function up()
    {
        Schema::create('tb_request', function (Blueprint $table) {
            $table->bigIncrements('req_id');
            $table->string('req_code')->unique(); // REQ-20251204-001
            $table->unsignedBigInteger('req_requester_id'); // FK -> users.id
            $table->string('req_rt_code'); // request type code, e.g. barang_besar
            $table->text('req_note')->nullable();
            $table->decimal('req_total', 15, 2)->default(0);
            $table->enum('req_status', ['pending','approved','rejected'])->default('pending');
            $table->timestamps();

            // Foreign keys
            $table->foreign('req_requester_id')->references('id')->on('users')->onDelete('cascade');

            // optional index
            $table->index('req_rt_code');
        });
    }

    public function down()
    {
        Schema::table('tb_request', function (Blueprint $table) {
            $table->dropForeign(['req_requester_id']);
        });
        Schema::dropIfExists('tb_request');
    }
}
