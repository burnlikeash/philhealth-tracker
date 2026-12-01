<?php

namespace App\Observers;

use App\Models\Claim;
use App\Models\ClaimAuditLog;
use App\Models\Department;
use App\Models\ProcessStage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ClaimObserver
{
    private array $trackedFields = [
        'transaction_number',
        'first_name',
        'middle_name',
        'last_name',
        'admission_date',
        'discharge_date',
        'department_id',
        'process_stage_id',
        'is_transmitted',
        'remarks',
    ];

    public function created(Claim $claim): void
    {
        $initialData = [];

        foreach ($this->trackedFields as $field) {
            $initialData[$this->humanLabel($field)] = [
                'old' => null,
                'new' => $this->formatValue($field, $claim->{$field}),
            ];
        }

        ClaimAuditLog::create([
            'claim_id' => $claim->id,
            'user_id' => Auth::id() ?? $claim->created_by,
            'action' => 'created',
            'changes' => $initialData,
        ]);
    }

    public function updated(Claim $claim): void
    {
        $changes = [];

        foreach ($this->trackedFields as $field) {
            if ($claim->wasChanged($field)) {
                $oldFormatted = $this->formatValue($field, $claim->getOriginal($field));
                $newFormatted = $this->formatValue($field, $claim->{$field});

                if ($oldFormatted !== $newFormatted) {
                    $changes[$this->humanLabel($field)] = [
                        'old' => $oldFormatted,
                        'new' => $newFormatted,
                    ];
                }
            }
        }

        if (empty($changes)) {
            return;
        }

        ClaimAuditLog::create([
            'claim_id' => $claim->id,
            'user_id' => Auth::id(),
            'action' => 'updated',
            'changes' => $changes,
        ]);
    }

    private function humanLabel(string $field): string
    {
        return match ($field) {
            'transaction_number' => 'Transaction #',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'admission_date' => 'Admission Date',
            'discharge_date' => 'Discharge Date',
            'department_id' => 'Department',
            'process_stage_id' => 'Process Stage',
            'is_transmitted' => 'Transmitted Status',
            'remarks' => 'Remarks',
            default => ucfirst(str_replace('_', ' ', $field)),
        };
    }

    private function formatValue(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return match ($field) {
            'department_id' => Department::find($value)?->name ?? (string) $value,
            'process_stage_id' => ProcessStage::find($value)?->name ?? (string) $value,
            'admission_date', 'discharge_date' => Carbon::parse($value)->format('m-d-Y'),
            'is_transmitted' => (bool) $value ? 'Transmitted' : 'Active',
            default => (string) $value,
        };
    }
}