@extends('layouts.app', ['title' => 'PhilHealth Claims Dashboard'])

@php
    $sortUrl = function (string $column) use ($filters, $sortBy, $direction) {
        $nextDir = ($sortBy === $column && $direction === 'asc') ? 'desc' : 'asc';
        return route('dashboard', array_filter([
            'department' => $filters['department'],
            'urgency' => $filters['urgency'],
            'stage' => $filters['stage'],
            'q' => $filters['q'] !== '' ? $filters['q'] : null,
            'sort' => $column,
            'dir' => $nextDir,
        ]));
    };

    $sortIndicator = function (string $column) use ($sortBy, $direction) {
        if ($sortBy !== $column) {
            return '↕';
        }
        return $direction === 'asc' ? '↑' : '↓';
    };

    $hasActiveFilter = !empty($filters['department']) || !empty($filters['urgency']) || !empty($filters['stage']) || $filters['q'] !== '';
@endphp

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Claims Tracking Dashboard</h1>
        <p class="text-sm text-slate-500">Click any KPI card to filter claims or click column headers to sort.</p>
    </div>
    <a href="{{ route('claims.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">
        + Log Claim
    </a>
</div>

{{-- Row 1: Total Claims + Urgency Brackets --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3 mb-6">
    <a href="{{ route('dashboard', ['sort' => $sortBy, 'dir' => $direction]) }}"
       class="bg-white p-4 rounded-lg border {{ !$hasActiveFilter ? 'border-blue-500 ring-1 ring-blue-500' : 'border-slate-200 hover:border-slate-300' }}">
        <div class="text-xs font-medium text-slate-500">Total Claims</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalClaims }}</div>
    </a>

    @foreach ($urgencyCounts as $item)
        @php $isSelected = $filters['urgency'] === $item['key']; @endphp
        <a href="{{ route('dashboard', array_filter([
                'urgency' => $isSelected ? null : $item['key'],
                'department' => $filters['department'],
                'stage' => $filters['stage'],
                'q' => $filters['q'] !== '' ? $filters['q'] : null,
                'sort' => $sortBy,
                'dir' => $direction,
            ])) }}"
           class="bg-white p-4 rounded-lg border {{ $isSelected ? 'border-blue-500 ring-1 ring-blue-500' : 'border-slate-200 hover:border-slate-300' }}">
            <span class="inline-block px-2 py-0.5 text-[11px] font-medium rounded border {{ $item['badge'] }}">
                {{ $item['label'] }}
            </span>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $item['count'] }}</div>
        </a>
    @endforeach
</div>

{{-- Row 2: Departments & Claim Process Stages --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg border border-slate-200">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">By Department (Click to Filter)</div>
        <div class="flex flex-wrap gap-2">
            @foreach ($departmentCounts as $dept)
                @php $isSelected = (string) $filters['department'] === (string) $dept['id']; @endphp
                <a href="{{ route('dashboard', array_filter([
                        'department' => $isSelected ? null : $dept['id'],
                        'urgency' => $filters['urgency'],
                        'stage' => $filters['stage'],
                        'q' => $filters['q'] !== '' ? $filters['q'] : null,
                        'sort' => $sortBy,
                        'dir' => $direction,
                    ])) }}"
                   class="px-3 py-2 rounded border text-sm flex items-center gap-2 {{ $isSelected ? 'bg-blue-50 border-blue-500 text-blue-900 font-medium' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    <span>{{ $dept['name'] }}</span>
                    <span class="px-1.5 py-0.5 text-xs rounded bg-white border border-slate-200 font-semibold">{{ $dept['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white p-4 rounded-lg border border-slate-200">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">By Process Stage (Click to Filter)</div>
        <div class="flex flex-wrap gap-2">
            @foreach ($stageCounts as $stage)
                @php $isSelected = (string) $filters['stage'] === (string) $stage['id']; @endphp
                <a href="{{ route('dashboard', array_filter([
                        'stage' => $isSelected ? null : $stage['id'],
                        'department' => $filters['department'],
                        'urgency' => $filters['urgency'],
                        'q' => $filters['q'] !== '' ? $filters['q'] : null,
                        'sort' => $sortBy,
                        'dir' => $direction,
                    ])) }}"
                   class="px-3 py-2 rounded border text-sm flex items-center gap-2 {{ $isSelected ? 'bg-blue-50 border-blue-500 text-blue-900 font-medium' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    <span>{{ $stage['name'] }}</span>
                    <span class="px-1.5 py-0.5 text-xs rounded bg-white border border-slate-200 font-semibold">{{ $stage['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Search & Clear Filters Bar --}}
<form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2 mb-4">
    @if ($filters['department'])
        <input type="hidden" name="department" value="{{ $filters['department'] }}">
    @endif
    @if ($filters['urgency'])
        <input type="hidden" name="urgency" value="{{ $filters['urgency'] }}">
    @endif
    @if ($filters['stage'])
        <input type="hidden" name="stage" value="{{ $filters['stage'] }}">
    @endif
    <input type="hidden" name="sort" value="{{ $sortBy }}">
    <input type="hidden" name="dir" value="{{ $direction }}">

    <input type="text" name="q" value="{{ $filters['q'] }}"
           placeholder="Search transaction # or patient name..."
           class="w-full sm:w-72 rounded border-slate-300 border bg-white px-3 py-1.5 text-sm">
    <button type="submit" class="px-3 py-1.5 rounded bg-slate-800 text-white text-sm hover:bg-slate-900">
        Search
    </button>

    @if ($hasActiveFilter)
        <a href="{{ route('dashboard', ['sort' => $sortBy, 'dir' => $direction]) }}"
           class="px-3 py-1.5 rounded border border-slate-300 bg-white text-slate-600 text-sm hover:bg-slate-50">
            Clear Filters
        </a>
    @endif
</form>

{{-- Sortable Claims Table --}}
<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('transaction_number') }}" class="hover:text-slate-900">
                        Transaction # <span class="text-xs text-slate-400">{{ $sortIndicator('transaction_number') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('patient') }}" class="hover:text-slate-900">
                        Patient (L, F M) <span class="text-xs text-slate-400">{{ $sortIndicator('patient') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('department') }}" class="hover:text-slate-900">
                        Dept <span class="text-xs text-slate-400">{{ $sortIndicator('department') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('stage') }}" class="hover:text-slate-900">
                        Process Stage <span class="text-xs text-slate-400">{{ $sortIndicator('stage') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('discharge_date') }}" class="hover:text-slate-900">
                        Discharge <span class="text-xs text-slate-400">{{ $sortIndicator('discharge_date') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">
                    <a href="{{ $sortUrl('days_elapsed') }}" class="hover:text-slate-900">
                        Urgency <span class="text-xs text-slate-400">{{ $sortIndicator('days_elapsed') }}</span>
                    </a>
                </th>
                <th class="py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($claims as $claim)
                <tr>
                    <td class="py-3 px-4 font-medium text-slate-900">{{ $claim->transaction_number }}</td>
                    <td class="py-3 px-4 text-slate-800">{{ $claim->patient_full_name }}</td>
                    <td class="py-3 px-4 text-slate-700">{{ $claim->department->name ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-700">{{ $claim->processStage->name ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-700">{{ $claim->discharge_date->format('m-d-Y') }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-0.5 text-xs font-medium rounded border {{ $claim->urgency_badge_classes }}">
                            {{ $claim->urgency_label }} ({{ $claim->days_elapsed }}d)
                        </span>
                    </td>
                    <td class="py-3 px-4 space-x-2 whitespace-nowrap">
                        <a href="{{ route('claims.show', $claim) }}" class="text-blue-600 hover:underline">View</a>
                        <a href="{{ route('claims.edit', $claim) }}" class="text-slate-700 hover:underline">Edit</a>

                        @if (!$claim->is_transmitted)
                            <form method="POST" action="{{ route('claims.advance-stage', $claim) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-emerald-700 hover:underline">Next Stage</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('claims.destroy', $claim) }}" class="inline"
                              onsubmit="return confirm('Delete this claim?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-6 px-4 text-center text-slate-500">No claims match the current filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $claims->links() }}
</div>
@endsection