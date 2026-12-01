@extends('layouts.app', ['title' => 'System Audit Log'])

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">System Audit Log</h1>
    <p class="text-sm text-slate-500">Chronological trail of all claim entries and edits.</p>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="py-3 px-4">Timestamp</th>
                <th class="py-3 px-4">User</th>
                <th class="py-3 px-4">Action</th>
                <th class="py-3 px-4">Transaction #</th>
                <th class="py-3 px-4">Changes</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                <tr class="align-top">
                    <td class="py-3 px-4 whitespace-nowrap text-slate-600">
                        {{ $log->created_at->format('m-d-Y h:i A') }}
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap font-medium text-slate-800">
                        {{ $log->user->name ?? 'System' }}
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <span class="px-2 py-0.5 text-xs rounded font-medium uppercase {{ $log->action === 'created' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        @if ($log->claim)
                            <a href="{{ route('claims.show', $log->claim) }}" class="text-blue-600 hover:underline font-medium">
                                {{ $log->claim->transaction_number }}
                            </a>
                        @else
                            <span class="text-slate-400">Deleted Claim</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-700 space-y-1">
                        @foreach (($log->changes ?? []) as $field => $diff)
                            <div>
                                <span class="font-semibold">{{ $field }}:</span>
                                @if ($log->action === 'created')
                                    <span>{{ $diff['new'] ?? '—' }}</span>
                                @else
                                    <span class="line-through text-slate-400">{{ $diff['old'] ?? '—' }}</span>
                                    <span class="mx-1">to</span>
                                    <span class="font-medium text-slate-900">{{ $diff['new'] ?? '—' }}</span>
                                @endif
                            </div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-6 px-4 text-center text-slate-500">No audit logs recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection