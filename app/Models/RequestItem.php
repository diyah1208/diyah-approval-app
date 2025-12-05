<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model
{
    protected $table = 'tb_request_items';
    protected $primaryKey = 'ritem_id';

    protected $fillable = [
        'ritem_req_id',
        'ritem_master_item_id',
        'ritem_description',
        'ritem_qty',
        'ritem_price',
        'ritem_subtotal'
    ];

    public function request()
    {
        return $this->belongsTo(RequestModel::class, 'ritem_req_id', 'req_id');
    }

    public function masterItem()
    {
        return $this->belongsTo(MasterItem::class, 'ritem_master_item_id', 'mi_id');
    }
}
