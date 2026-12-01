@extends('layouts.app', ['title' => 'System Users'])

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-900">System Users</h1>
    <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">
        + Create User
    </a>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Email</th>
                <th class="py-3 px-4">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $user)
                <tr>
                    <td class="py-3 px-4 font-medium text-slate-900">{{ $user->name }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $user->email }}</td>
                    <td class="py-3 px-4">
                        @if ($user->is_active)
                            <span class="px-2 py-0.5 text-xs rounded bg-emerald-100 text-emerald-800">Active</span>
                        @else
                            <span class="px-2 py-0.5 text-xs rounded bg-slate-200 text-slate-700">Inactive</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection