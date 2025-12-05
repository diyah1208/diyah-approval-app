<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbApprovalsTable extends Migration
{
    public function up()
    {
        Schema::create('tb_approvals', function (Blueprint $table) {
            $table->bigIncrements('appr_id');
            $table->unsignedBigInteger('appr_req_id'); // FK -> tb_request.req_id
            $table->unsignedTinyInteger('appr_level'); // 1,2,3
            $table->string('appr_role'); // expected role for this level
            $table->unsignedBigInteger('appr_approver_id')->nullable(); // FK -> users.id (who acted)
            $table->enum('appr_status', ['pending','approved','rejected'])->default('pending');
            $table->text('appr_comment')->nullable();
            $table->timestamp('appr_acted_at')->nullable();
            $table->timestamps();

            $table->foreign('appr_req_id')->references('req_id')->on('tb_request')->onDelete('cascade');
            $table->foreign('appr_approver_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['appr_req_id','appr_level']);
        });
    }

    public function down()
    {
        Schema::table('tb_approvals', function (Blueprint $table) {
            $table->dropForeign(['appr_req_id']);
            $table->dropForeign(['appr_approver_id']);
        });
        Schema::dropIfExists('tb_approvals');
    }
}
