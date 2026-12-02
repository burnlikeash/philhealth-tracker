<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Claim extends Model
{
    protected $fillable = [
        'transaction_number',
        'first_name',
        'middle_name',
        'last_name',
        'admission_date',
        'discharge_date',
        'department_id',
        'process_stage_id',
        'is_transmitted',
        'transmitted_at',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'discharge_date' => 'date',
            'is_transmitted' => 'boolean',
            'transmitted_at' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function processStage(): BelongsTo
    {
        return $this->belongsTo(ProcessStage::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(ClaimAuditLog::class)->latest();
    }

    protected function patientFullName(): Attribute
    {
        return Attribute::get(function (): string {
            $middle = $this->middle_name ? ' ' . trim($this->middle_name) : '';
            return strtoupper(trim($this->last_name)) . ', ' . trim($this->first_name) . $middle;
        });
    }

    protected function daysElapsed(): Attribute
    {
        return Attribute::get(function (): int {
            if (! $this->discharge_date) {
                return 0;
            }

            $discharge = Carbon::parse($this->discharge_date)->startOfDay();
            $today = now()->startOfDay();

            // If discharge date is today or in the future, clamp to 0
            if ($discharge->greaterThanOrEqualTo($today)) {
                return 0;
            }

            return (int) $discharge->diffInDays($today);
        });
    }

    protected function urgencyKey(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->is_transmitted) {
                return 'transmitted';
            }

            $days = $this->days_elapsed;

            return match (true) {
                $days <= 15 => 'on_track',
                $days <= 30 => 'normal',
                $days <= 45 => 'attention',
                $days <= 60 => 'urgent',
                default => 'overdue',
            };
        });
    }

    protected function urgencyLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->urgency_key) {
            'transmitted' => 'Transmitted',
            'on_track' => 'On Track',
            'normal' => 'Normal',
            'attention' => 'Attention',
            'urgent' => 'Urgent',
            'overdue' => 'Overdue',
            default => 'On Track',
        });
    }

    protected function urgencyBadgeClasses(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->urgency_key) {
            'transmitted' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'on_track' => 'bg-green-100 text-green-800 border-green-200',
            'normal' => 'bg-sky-100 text-sky-800 border-sky-200',
            'attention' => 'bg-amber-100 text-amber-800 border-amber-200',
            'urgent' => 'bg-orange-100 text-orange-800 border-orange-200',
            'overdue' => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        });
    }
}