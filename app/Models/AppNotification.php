<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
