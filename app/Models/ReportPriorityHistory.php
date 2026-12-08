<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportPriorityHistory extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
