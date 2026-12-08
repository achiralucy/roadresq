<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportImage extends Model
{
    public $timestamps = false;

    protected $fillable = ['report_id', 'uploaded_by', 'file_path', 'image_type', 'mime_type', 'file_size', 'uploaded_at'];

    protected $casts = ['uploaded_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
