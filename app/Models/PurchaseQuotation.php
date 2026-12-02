<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseQuotation extends Model
{
    protected $fillable = [
        'purchase_id',
        'supplier_id',
        'vendor_name',
        'total_price',
        'attachment_path',
        'is_selected',
        'notes',
    ];

    protected function casts(): array
    {
        return ['is_selected' => 'boolean'];
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
