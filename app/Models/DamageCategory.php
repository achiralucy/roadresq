<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageCategory extends Model
{
    protected $fillable = ['infrastructure_category_id', 'name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function infrastructureCategory()
    {
        return $this->belongsTo(InfrastructureCategory::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
