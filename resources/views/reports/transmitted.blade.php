@extends('layouts.app', ['title' => 'Transmitted Claims Report'])

@section('content')
<style>
    @media print {
        nav,
        .no-print {
            display: none !important;
        }
        main {
            padding: 0 !important;
            max-width: 100% !important;
        }
        .print-border {
            border-color: #0f172a !important;
        }
    }
</style>

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Transmitted Claims Report</h1>
        <p class="text-base text-slate-700 mt-1">
            Fill in any combination of filters below, or leave them all blank to view all transmitted claims.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 no-print">
        <button type="button" onclick="window.print()"
                class="bg-blue-700 hover:bg-blue-800 text-white text-base font-semibold px-5 py-2.5 rounded-lg">
            Print Report
        </button>
    </div>
</div>

{{-- Independent Filter Form --}}
<form method="GET" action="{{ route('reports.transmitted') }}"
      class="bg-white p-5 rounded-xl border-2 border-slate-300 mb-6 no-print">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label for="date_from" class="block text-base font-bold text-slate-900 mb-1.5">
                Transmitted From
            </label>
            <input id="date_from" type="date" name="date_from" value="{{ $filters['date_from'] }}"
                   class="w-full rounded-lg border-2 border-slate-400 bg-white px-3.5 py-2.5 text-base text-slate-900">
        </div>

        <div>
            <label for="date_to" class="block text-base font-bold text-slate-900 mb-1.5">
                Transmitted To
            </label>
            <input id="date_to" type="date" name="date_to" value="{{ $filters['date_to'] }}"
                   class="w-full rounded-lg border-2 border-slate-400 bg-white px-3.5 py-2.5 text-base text-slate-900">
        </div>

        <div>
            <label for="department_id" class="block text-base font-bold text-slate-900 mb-1.5">
                Department
            </label>
            <select id="department_id" name="department_id"
                    class="w-full rounded-lg border-2 border-slate-400 bg-white px-3.5 py-2.5 text-base text-slate-900">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (string) $filters['department_id'] === (string) $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="patient" class="block text-base font-bold text-slate-900 mb-1.5">
                Patient Name
            </label>
            <input id="patient" type="text" name="patient" value="{{ $filters['patient'] }}"
                   placeholder="Last or First name"
                   class="w-full rounded-lg border-2 border-slate-400 bg-white px-3.5 py-2.5 text-base text-slate-900">
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 mt-5">
        <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-base font-semibold px-5 py-2.5 rounded-lg">
            Generate Report
        </button>
        <a href="{{ route('reports.transmitted') }}"
           class="bg-white hover:bg-slate-100 text-slate-900 border-2 border-slate-400 text-base font-semibold px-5 py-2.5 rounded-lg">
            Reset Filters
        </a>
    </div>
</form>

{{-- Report Summary Count & Active Filter Summary --}}
<div class="bg-white p-5 rounded-xl border-2 border-slate-300 print-border mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="text-base font-bold text-slate-900">Number of Results in Report</div>
        <div class="text-3xl font-bold text-slate-950 mt-1">{{ $totalResults }}</div>
    </div>

    <div class="text-base text-slate-800 space-y-1">
        <div>
            <span class="font-bold">Transmitted Date Range:</span>
            {{ $filters['date_from'] ? \Carbon\Carbon::parse($filters['date_from'])->format('m/d/Y') : 'Any Start Date' }}
            to
            {{ $filters['date_to'] ? \Carbon\Carbon::parse($filters['date_to'])->format('m/d/Y') : 'Any End Date' }}
        </div>
        <div>
            <span class="font-bold">Department:</span>
            {{ $filters['department_id'] ? (optional($departments->firstWhere('id', (int) $filters['department_id']))->name ?? 'Selected') : 'All Departments' }}
        </div>
        <div>
            <span class="font-bold">Patient Filter:</span>
            {{ $filters['patient'] !== '' ? $filters['patient'] : 'All Patients' }}
        </div>
    </div>
</div>

{{-- Report Table --}}
<div class="bg-white rounded-xl border-2 border-slate-300 print-border overflow-x-auto">
    <table class="w-full text-left border-collapse text-base">
        <thead class="bg-slate-100 border-b-2 border-slate-300 print-border text-slate-900 font-bold">
            <tr>
                <th class="py-4 px-4">#</th>
                <th class="py-4 px-4">Transaction Number</th>
                <th class="py-4 px-4">Patient (Last, First)</th>
                <th class="py-4 px-4">Admission Date</th>
                <th class="py-4 px-4">Discharge Date</th>
                <th class="py-4 px-4">Department</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($claims as $index => $claim)
                <tr class="hover:bg-slate-50">
                    <td class="py-4 px-4 text-slate-800 font-semibold">{{ $index + 1 }}</td>
                    <td class="py-4 px-4 font-bold text-slate-950">{{ $claim->transaction_number }}</td>
                    <td class="py-4 px-4 text-slate-900">
                        {{ strtoupper(trim($claim->last_name)) }}, {{ trim($claim->first_name) }}
                    </td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">
                        {{ $claim->admission_date->format('m/d/Y') }}
                    </td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">
                        {{ $claim->discharge_date->format('m/d/Y') }}
                    </td>
                    <td class="py-4 px-4 text-slate-900 whitespace-nowrap">
                        {{ $claim->department->name ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-8 px-4 text-center text-lg text-slate-700">
                        No transmitted claims match your selected filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection