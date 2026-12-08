<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfrastructureCategory extends Model
{
    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function damageCategories()
    {
        return $this->hasMany(DamageCategory::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
