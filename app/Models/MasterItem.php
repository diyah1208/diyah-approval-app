<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterItem extends Model
{
    protected $table = 'tb_master_items';
    protected $primaryKey = 'mi_id';

    protected $fillable = [
        'mi_kode_barang',
        'mi_nama_barang',
        'mi_qty',
        'mi_harga'
    ];
}
