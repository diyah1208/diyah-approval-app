<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestType extends Model
{
    protected $table = 'tb_request_types';
    protected $primaryKey = 'rt_id';

    protected $fillable = [
        'rt_code',
        'rt_name',
        'rt_desc'
    ];

    public function approvalPaths()
    {
        return $this->hasMany(ApprovalPath::class, 'ap_rt_code', 'rt_code');
    }
}
