<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $fillable = [
        'workflow_id',
        'requester_id',
        'reference_type',
        'reference_id',
        'current_step',
        'status',
    ];

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function histories()
    {
        return $this->hasMany(ApprovalHistory::class, 'request_id')->orderBy('acted_at');
    }
}
