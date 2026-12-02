<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    protected $fillable = ['workflow_id', 'step_order', 'role_id', 'condition_rule'];

    protected function casts(): array
    {
        return ['condition_rule' => 'array'];
    }

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
