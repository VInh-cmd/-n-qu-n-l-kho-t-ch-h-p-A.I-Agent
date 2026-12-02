<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCheck extends Model
{
    protected $fillable = [
        'check_code',
        'user_id',
        'check_date',
        'status',
        'notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'check_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lines()
    {
        return $this->hasMany(InventoryCheckLine::class, 'check_id');
    }
}
