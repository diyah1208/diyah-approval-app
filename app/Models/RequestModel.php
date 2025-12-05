<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestModel extends Model
{
    protected $table = 'tb_request';
    protected $primaryKey = 'req_id';

    protected $fillable = [
        'req_code',
        'req_requester_id',
        'req_rt_code',
        'req_note',
        'req_total',
        'req_status'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'req_requester_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(RequestItem::class, 'ritem_req_id', 'req_id');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'appr_req_id', 'req_id')->orderBy('appr_level');
    }

    public function requestType()
    {
        return $this->belongsTo(RequestType::class, 'req_rt_code', 'rt_code');
    }
}
