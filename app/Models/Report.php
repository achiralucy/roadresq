<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const STATUSES = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diverifikasi' => 'Diverifikasi',
        'dalam_penanganan' => 'Dalam Penanganan',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];

    // status yang boleh dilihat publik (sudah lolos verifikasi)
    public const PUBLIC_STATUSES = ['diverifikasi', 'dalam_penanganan', 'selesai'];

    // transisi status yang boleh dilakukan Pengawas Lapangan
    public const TRANSITIONS = [
        'menunggu_verifikasi' => ['diverifikasi', 'ditolak'],
        'diverifikasi' => ['dalam_penanganan'],
        'dalam_penanganan' => ['selesai'],
    ];

    public const URGENCIES = [
        'rendah' => 'Rendah',
        'sedang' => 'Sedang',
        'tinggi' => 'Tinggi',
    ];

    public const MAX_INITIAL_PHOTOS = 15;

    protected $fillable = [
        'code', 'reporter_id', 'infrastructure_category_id', 'damage_category_id', 'title', 'description',
        'urgency', 'status', 'address', 'latitude', 'longitude', 'verified_at', 'archived_at', 'archived_by',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'archived_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function infrastructureCategory()
    {
        return $this->belongsTo(InfrastructureCategory::class);
    }

    public function damageCategory()
    {
        return $this->belongsTo(DamageCategory::class);
    }

    public function images()
    {
        return $this->hasMany(ReportImage::class);
    }

    public function initialImages()
    {
        return $this->hasMany(ReportImage::class)->where('image_type', 'initial');
    }

    public function completionImages()
    {
        return $this->hasMany(ReportImage::class)->where('image_type', 'completion');
    }

    public function assignments()
    {
        return $this->hasMany(ReportAssignment::class)->latest('assigned_at');
    }

    public function activeAssignments()
    {
        return $this->hasMany(ReportAssignment::class)->whereNull('ended_at');
    }

    public function statusHistories()
    {
        return $this->hasMany(ReportStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function priorityHistories()
    {
        return $this->hasMany(ReportPriorityHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function archiveHistories()
    {
        return $this->hasMany(ReportArchiveHistory::class)->orderBy('created_at')->orderBy('id');
    }

    /** Laporan yang boleh tampil di halaman publik. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->whereIn('status', self::PUBLIC_STATUSES)->whereNull('archived_at');
    }

    public function scopeNotArchived(Builder $q): Builder
    {
        return $q->whereNull('archived_at');
    }

    /** Batasi laporan pada penugasan aktif milik pengawas tertentu (dipakai di semua query pengawas). */
    public function scopeAssignedTo(Builder $q, int $userId): Builder
    {
        return $q->whereHas('activeAssignments', fn ($a) => $a->where('field_supervisor_id', $userId));
    }

    /** Filter yang sama dipakai di layar dan di ekspor. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, function ($q, $s) {
                $s = '%'.mb_strtolower($s).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(title) LIKE ?', [$s])
                    ->orWhereRaw('LOWER(code) LIKE ?', [$s])
                    ->orWhereRaw('LOWER(COALESCE(address, \'\')) LIKE ?', [$s]));
            })
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['urgency'] ?? null, fn ($q, $v) => $q->where('urgency', $v))
            ->when($f['category'] ?? null, fn ($q, $v) => $q->where('infrastructure_category_id', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));
    }

    public function isPublished(): bool
    {
        return in_array($this->status, self::PUBLIC_STATUSES, true) && $this->archived_at === null;
    }

    public function isAssignedTo(int $userId): bool
    {
        return $this->activeAssignments()->where('field_supervisor_id', $userId)->exists();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function urgencyLabel(): string
    {
        return self::URGENCIES[$this->urgency] ?? $this->urgency;
    }

    public function allowedNextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }
}
