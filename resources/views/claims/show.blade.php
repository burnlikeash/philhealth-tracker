@extends('layouts.app', ['title' => 'Claim Details & Audit History'])

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white p-6 rounded-lg border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">{{ $claim->transaction_number }}</h1>
                <p class="text-sm text-slate-600">{{ $claim->patient_full_name }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-xs font-medium rounded border {{ $claim->urgency_badge_classes }}">
                    {{ $claim->urgency_label }} ({{ $claim->days_elapsed }}d)
                </span>
                <a href="{{ route('claims.edit', $claim) }}" class="px-3 py-1.5 text-sm rounded bg-slate-100 hover:bg-slate-200 text-slate-800">
                    Edit
                </a>
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 text-sm rounded border border-slate-200 hover:bg-slate-50 text-slate-600">
                    Back
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-t border-slate-100 pt-4">
            <div>
                <dt class="text-slate-500">Department</dt>
                <dd class="font-medium text-slate-900">{{ $claim->department->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Process Stage</dt>
                <dd class="font-medium text-slate-900">{{ $claim->processStage->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Admission Date</dt>
                <dd class="font-medium text-slate-900">{{ $claim->admission_date->format('m-d-Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Discharge Date</dt>
                <dd class="font-medium text-slate-900">{{ $claim->discharge_date->format('m-d-Y') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-slate-500">Remarks</dt>
                <dd class="text-slate-800">{{ $claim->remarks ?: 'None' }}</dd>
            </div>
        </dl>
    </div>

    {{-- Audit History Card --}}
    <div class="bg-white p-6 rounded-lg border border-slate-200">
        <h2 class="text-base font-bold text-slate-900 mb-4">Audit History</h2>

        @forelse ($claim->auditLogs as $log)
            <div class="border-l-2 border-slate-200 pl-4 pb-5 last:pb-0">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-1.5">
                    <span class="px-2 py-0.5 rounded font-medium uppercase {{ $log->action === 'created' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $log->action }}
                    </span>
                    <span class="font-medium text-slate-700">{{ $log->user->name ?? 'System' }}</span>
                    <span>•</span>
                    <span>{{ $log->created_at->format('m-d-Y h:i A') }}</span>
                </div>

                @if (!empty($log->changes))
                    <ul class="text-xs text-slate-700 space-y-1 bg-slate-50 p-3 rounded border border-slate-100">
                        @foreach ($log->changes as $field => $diff)
                            <li>
                                <span class="font-semibold text-slate-800">{{ $field }}:</span>
                                @if ($log->action === 'created')
                                    <span>{{ $diff['new'] ?? '—' }}</span>
                                @else
                                    <span class="line-through text-slate-400">{{ $diff['old'] ?? '—' }}</span>
                                    <span class="mx-1 text-slate-400">to</span>
                                    <span class="font-medium text-slate-900">{{ $diff['new'] ?? '—' }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">No audit entries recorded for this claim yet.</p>
        @endforelse
    </div>
</div>
@endsection