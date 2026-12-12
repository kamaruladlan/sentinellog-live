<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    public const SEVERITIES = ['Low', 'Medium', 'High', 'Critical'];
    public const STATUSES = ['Open', 'Investigating', 'Resolved', 'Closed'];

    protected $fillable = [
        'title',
        'category_id',
        'severity',
        'status',
        'affected_asset',
        'date_detected',
        'description',
        'action_taken',
        'reported_by',
    ];

    protected function casts(): array
    {
        return [
            'date_detected' => 'date',
        ];
    }

    /**
     * Generate the reference number (INC-YYYY-NNNN) once the record has an id.
     */
    protected static function booted(): void
    {
        static::created(function (Incident $incident) {
            $incident->reference_no = sprintf('INC-%s-%04d', now()->format('Y'), $incident->id);
            $incident->saveQuietly();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function isCritical(): bool
    {
        return $this->severity === 'Critical';
    }
}
