<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Department;
use App\Models\ProcessStage;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $allClaims = Claim::with(['department', 'processStage', 'creator'])->get();

        $departments = Department::orderBy('name')->get();
        $stages = ProcessStage::orderBy('sort_order')->orderBy('name')->get();

        // 1. Total claims count
        $totalClaims = $allClaims->count();

        // 2. Count per department (includes newly added departments automatically)
        $departmentCounts = $departments->mapWithKeys(function (Department $dept) use ($allClaims) {
            return [
                $dept->id => [
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'count' => $allClaims->where('department_id', $dept->id)->count(),
                ],
            ];
        });

        // 3. Count per urgency bracket (computed dynamically)
        $urgencyDefinitions = [
            'on_track' => ['label' => 'On Track (1–15d)', 'badge' => 'bg-green-100 text-green-800 border-green-200'],
            'normal' => ['label' => 'Normal (16–30d)', 'badge' => 'bg-sky-100 text-sky-800 border-sky-200'],
            'attention' => ['label' => 'Attention (31–45d)', 'badge' => 'bg-amber-100 text-amber-800 border-amber-200'],
            'urgent' => ['label' => 'Urgent (46–60d)', 'badge' => 'bg-orange-100 text-orange-800 border-orange-200'],
            'overdue' => ['label' => 'Overdue (61+d)', 'badge' => 'bg-red-100 text-red-800 border-red-200'],
            'transmitted' => ['label' => 'Transmitted', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        ];

        $urgencyCounts = collect($urgencyDefinitions)->map(function (array $meta, string $key) use ($allClaims) {
            return [
                'key' => $key,
                'label' => $meta['label'],
                'badge' => $meta['badge'],
                'count' => $allClaims->filter(fn (Claim $c) => $c->urgency_key === $key)->count(),
            ];
        });

        // 4. Count per claim process stage
        $stageCounts = $stages->mapWithKeys(function (ProcessStage $stage) use ($allClaims) {
            return [
                $stage->id => [
                    'id' => $stage->id,
                    'name' => $stage->name,
                    'count' => $allClaims->where('process_stage_id', $stage->id)->count(),
                ],
            ];
        });

        // Active filters from clickable KPI cards or search bar
        $filters = [
            'department' => $request->query('department'),
            'urgency' => $request->query('urgency'),
            'stage' => $request->query('stage'),
            'q' => trim((string) $request->query('q', '')),
        ];

        $filtered = $this->applyFilters($allClaims, $filters);

        // Sorting setup
        $allowedSorts = [
            'transaction_number',
            'patient',
            'department',
            'stage',
            'admission_date',
            'discharge_date',
            'days_elapsed',
        ];

        $sortBy = in_array($request->query('sort'), $allowedSorts, true)
            ? $request->query('sort')
            : 'days_elapsed';

        $direction = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $sorted = $this->applySort($filtered, $sortBy, $direction)->values();

        // Manual pagination over the filtered/sorted collection so dynamic accessors sort accurately
        $perPage = 15;
        $currentPage = max(1, (int) $request->query('page', 1));
        $paginatedClaims = new \Illuminate\Pagination\LengthAwarePaginator(
            $sorted->forPage($currentPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('dashboard', [
            'totalClaims' => $totalClaims,
            'departmentCounts' => $departmentCounts,
            'urgencyCounts' => $urgencyCounts,
            'stageCounts' => $stageCounts,
            'filters' => $filters,
            'sortBy' => $sortBy,
            'direction' => $direction,
            'claims' => $paginatedClaims,
        ]);
    }

    private function applyFilters(Collection $claims, array $filters): Collection
    {
        return $claims->filter(function (Claim $claim) use ($filters): bool {
            if (! empty($filters['department']) && (string) $claim->department_id !== (string) $filters['department']) {
                return false;
            }

            if (! empty($filters['urgency']) && $claim->urgency_key !== $filters['urgency']) {
                return false;
            }

            if (! empty($filters['stage']) && (string) $claim->process_stage_id !== (string) $filters['stage']) {
                return false;
            }

            if ($filters['q'] !== '') {
                $needle = mb_strtolower($filters['q']);
                $haystack = mb_strtolower(
                    $claim->transaction_number . ' ' .
                    $claim->patient_full_name . ' ' .
                    optional($claim->department)->name . ' ' .
                    optional($claim->processStage)->name
                );

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        });
    }

    private function applySort(Collection $claims, string $sortBy, string $direction): Collection
    {
        $sorted = match ($sortBy) {
            'transaction_number' => $claims->sortBy(fn (Claim $c) => mb_strtolower($c->transaction_number)),
            'patient' => $claims->sortBy(fn (Claim $c) => mb_strtolower($c->patient_full_name)),
            'department' => $claims->sortBy(fn (Claim $c) => mb_strtolower(optional($c->department)->name ?? '')),
            'stage' => $claims->sortBy(fn (Claim $c) => mb_strtolower(optional($c->processStage)->name ?? '')),
            'admission_date' => $claims->sortBy(fn (Claim $c) => optional($c->admission_date)->timestamp ?? 0),
            'discharge_date' => $claims->sortBy(fn (Claim $c) => optional($c->discharge_date)->timestamp ?? 0),
            default => $claims->sortBy(fn (Claim $c) => $c->days_elapsed),
        };

        return $direction === 'desc' ? $sorted->reverse() : $sorted;
    }
}