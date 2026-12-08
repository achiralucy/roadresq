<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemConfiguration extends Model
{
    public const CREATED_AT = null;

    protected $fillable = ['key', 'value', 'updated_by'];

    /** Ambil nilai konfigurasi, kalau belum ada pakai nilai dari .env (config/roadresq.php). */
    public static function get(string $key, $default = null)
    {
        $row = static::where('key', $key)->first();

        return $row?->value ?? config('roadresq.'.$key, $default);
    }
}
