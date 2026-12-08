<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportAssignment extends Model
{
    public $timestamps = false;

    protected $fillable = ['report_id', 'field_supervisor_id', 'assigned_by_dinas_id', 'assigned_at', 'ended_at', 'ended_by', 'assignment_note'];

    protected $casts = ['assigned_at' => 'datetime', 'ended_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'field_supervisor_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by_dinas_id');
    }

    public function endedBy()
    {
        return $this->belongsTo(User::class, 'ended_by');
    }
}
