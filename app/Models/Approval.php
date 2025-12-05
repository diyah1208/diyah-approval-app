<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $table = 'tb_approvals';
    protected $primaryKey = 'appr_id';

    protected $fillable = [
        'appr_req_id',
        'appr_level',
        'appr_role',
        'appr_approver_id',
        'appr_status',
        'appr_comment',
        'appr_acted_at'
    ];

    public function request()
    {
        return $this->belongsTo(RequestModel::class, 'appr_req_id', 'req_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'appr_approver_id', 'id');
    }
}
