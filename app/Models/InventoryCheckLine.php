<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCheckLine extends Model
{
    protected $fillable = [
        'check_id',
        'product_id',
        'system_qty',
        'counted_qty',
        'difference',
        'notes',
    ];

    public function check()
    {
        return $this->belongsTo(InventoryCheck::class, 'check_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
