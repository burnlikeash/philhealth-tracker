<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransmittedReportController extends Controller
{
    public function index(Request $request): View
    {
        $departments = Department::orderBy('name')->get();

        $filters = [
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
            'department_id' => $request->query('department_id'),
            'patient' => trim((string) $request->query('patient', '')),
        ];

        $query = Claim::with(['department', 'processStage'])
            ->where(function (Builder $q) {
                $q->where('is_transmitted', true)
                    ->orWhereHas('processStage', function (Builder $stageQuery) {
                        $stageQuery->whereRaw('LOWER(name) = ?', ['transmitted']);
                    });
            });

        if (! empty($filters['date_from'])) {
            $query->whereRaw('COALESCE(transmitted_at, DATE(updated_at)) >= ?', [$filters['date_from']]);
        }

        if (! empty($filters['date_to'])) {
            $query->whereRaw('COALESCE(transmitted_at, DATE(updated_at)) <= ?', [$filters['date_to']]);
        }

        if (! empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if ($filters['patient'] !== '') {
            $term = '%' . mb_strtolower($filters['patient']) . '%';
            $query->where(function (Builder $patientQuery) use ($term) {
                $patientQuery->whereRaw('LOWER(last_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(first_name) LIKE ?', [$term])
                    ->orWhereRaw("LOWER(CONCAT(last_name, ', ', first_name, ' ', COALESCE(middle_name, ''))) LIKE ?", [$term])
                    ->orWhereRaw("LOWER(CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name)) LIKE ?", [$term]);
            });
        }

        $claims = $query
            ->orderByRaw('COALESCE(transmitted_at, DATE(updated_at)) DESC')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('reports.transmitted', [
            'claims' => $claims,
            'totalResults' => $claims->count(),
            'departments' => $departments,
            'filters' => $filters,
        ]);
    }
}