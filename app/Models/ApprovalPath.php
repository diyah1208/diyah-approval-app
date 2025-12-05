<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalPath extends Model
{
    protected $table = 'tb_approval_paths';
    protected $primaryKey = 'ap_id';

    protected $fillable = [
        'ap_rt_code',
        'ap_step',
        'ap_role',
    ];

    public function requestType()
    {
        return $this->belongsTo(RequestType::class, 'ap_rt_code', 'rt_code');
    }
}
