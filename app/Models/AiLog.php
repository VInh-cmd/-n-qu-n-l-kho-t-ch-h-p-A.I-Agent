<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiLog extends Model
{
    protected $fillable = ['reference_type', 'reference_id', 'agent_name', 'summary', 'warning_json'];

    protected function casts(): array
    {
        return ['warning_json' => 'array'];
    }
}
