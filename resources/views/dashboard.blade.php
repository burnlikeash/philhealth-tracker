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
<div class="flex flex-wrap items-center justify-between gap-4 mb-7">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">PhilHealth Claims Dashboard</h1>
        <p class="text-base text-slate-700 mt-1">
            Tap any box below to filter claims, or tap a column title to sort the list.
        </p>
    </div>
    <a href="{{ route('claims.create') }}"
       class="bg-blue-700 hover:bg-blue-800 text-white text-base font-semibold px-5 py-3 rounded-lg">
        + Log New Claim
    </a>
</div>

{{-- Total & Urgency Summary Boxes --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
    <a href="{{ route('dashboard', ['sort' => $sortBy, 'dir' => $direction]) }}"
       class="bg-white p-5 rounded-xl border-2 {{ !$hasActiveFilter ? 'border-blue-700 bg-blue-50/40' : 'border-slate-300 hover:border-slate-500' }}">
        <div class="text-base font-semibold text-slate-800">All Claims</div>
        <div class="text-3xl font-bold text-slate-950 mt-2">{{ $totalClaims }}</div>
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
           class="bg-white p-5 rounded-xl border-2 {{ $isSelected ? 'border-blue-700 bg-blue-50/40' : 'border-slate-300 hover:border-slate-500' }}">
            <span class="inline-block px-3 py-1 text-sm font-bold rounded-md border {{ $item['badge'] }}">
                {{ $item['label'] }}
            </span>
            <div class="text-3xl font-bold text-slate-950 mt-2">{{ $item['count'] }}</div>
        </a>
    @endforeach
</div>

{{-- Department & Process Stage Boxes --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-7">
    <div class="bg-white p-5 rounded-xl border-2 border-slate-300">
        <div class="text-base font-bold text-slate-900 mb-3">Departments (Tap to Filter)</div>
        <div class="flex flex-wrap gap-3">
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
                   class="px-4 py-2.5 rounded-lg border-2 text-base flex items-center gap-3 {{ $isSelected ? 'bg-blue-50 border-blue-700 text-blue-950 font-bold' : 'bg-white border-slate-300 text-slate-900 hover:bg-slate-50' }}">
                    <span>{{ $dept['name'] }}</span>
                    <span class="px-2.5 py-0.5 text-sm rounded-md bg-slate-100 border border-slate-300 font-bold">{{ $dept['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border-2 border-slate-300">
        <div class="text-base font-bold text-slate-900 mb-3">Process Stages (Tap to Filter)</div>
        <div class="flex flex-wrap gap-3">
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
                   class="px-4 py-2.5 rounded-lg border-2 text-base flex items-center gap-3 {{ $isSelected ? 'bg-blue-50 border-blue-700 text-blue-950 font-bold' : 'bg-white border-slate-300 text-slate-900 hover:bg-slate-50' }}">
                    <span>{{ $stage['name'] }}</span>
                    <span class="px-2.5 py-0.5 text-sm rounded-md bg-slate-100 border border-slate-300 font-bold">{{ $stage['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Search & Reset Bar --}}
<form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3 mb-5">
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

    <label for="dashboard-search" class="sr-only">Search claims</label>
    <input id="dashboard-search" type="text" name="q" value="{{ $filters['q'] }}"
           placeholder="Search transaction # or patient name..."
           class="w-full sm:w-96 rounded-lg border-2 border-slate-400 bg-white px-4 py-2.5 text-base text-slate-900">

    <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-base font-semibold">
        Search
    </button>

    @if ($hasActiveFilter)
        <a href="{{ route('dashboard', ['sort' => $sortBy, 'dir' => $direction]) }}"
           class="px-5 py-2.5 rounded-lg border-2 border-slate-400 bg-white hover:bg-slate-100 text-slate-900 text-base font-semibold">
            Show All Claims
        </a>
    @endif
</form>

{{-- Claims Table --}}
<div class="bg-white rounded-xl border-2 border-slate-300 overflow-x-auto">
    <table class="w-full text-left border-collapse text-base">
        <thead class="bg-slate-100 border-b-2 border-slate-300 text-slate-900 font-bold">
            <tr>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('transaction_number') }}" class="hover:underline">
                        Transaction # <span>{{ $sortIndicator('transaction_number') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('patient') }}" class="hover:underline">
                        Patient Name <span>{{ $sortIndicator('patient') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('department') }}" class="hover:underline">
                        Department <span>{{ $sortIndicator('department') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('stage') }}" class="hover:underline">
                        Process Stage <span>{{ $sortIndicator('stage') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('discharge_date') }}" class="hover:underline">
                        Discharge Date <span>{{ $sortIndicator('discharge_date') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">
                    <a href="{{ $sortUrl('days_elapsed') }}" class="hover:underline">
                        Urgency <span>{{ $sortIndicator('days_elapsed') }}</span>
                    </a>
                </th>
                <th class="py-4 px-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($claims as $claim)
                <tr class="hover:bg-slate-50">
                    <td class="py-4 px-4 font-bold text-slate-950 whitespace-nowrap">{{ $claim->transaction_number }}</td>
                    <td class="py-4 px-4 text-slate-900">{{ $claim->patient_full_name }}</td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">{{ $claim->department->name ?? '-' }}</td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">{{ $claim->processStage->name ?? '-' }}</td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">{{ $claim->discharge_date->format('m/d/Y') }}</td>
                    <td class="py-4 px-4 whitespace-nowrap">
                        <span class="inline-block px-3 py-1 text-sm font-bold rounded-md border {{ $claim->urgency_badge_classes }}">
                            {{ $claim->urgency_label }} ({{ $claim->days_elapsed }}d)
                        </span>
                    </td>
                    <td class="py-4 px-4 whitespace-nowrap">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('claims.show', $claim) }}"
                               class="px-3 py-1.5 rounded-md border border-blue-700 text-blue-800 hover:bg-blue-50 font-semibold text-sm">
                                View
                            </a>
                            <a href="{{ route('claims.edit', $claim) }}"
                               class="px-3 py-1.5 rounded-md border border-slate-400 text-slate-900 hover:bg-slate-100 font-semibold text-sm">
                                Edit
                            </a>
                            @if (!$claim->is_transmitted)
                                <form method="POST" action="{{ route('claims.advance-stage', $claim) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-md border border-emerald-700 bg-emerald-50 text-emerald-900 hover:bg-emerald-100 font-semibold text-sm">
                                        Next Stage
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('claims.destroy', $claim) }}" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete claim {{ $claim->transaction_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-md border border-red-700 text-red-800 hover:bg-red-50 font-semibold text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-8 px-4 text-center text-lg text-slate-700">
                        No claims match your current selection.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5 text-base">
    {{ $claims->links() }}
</div>
@endsection