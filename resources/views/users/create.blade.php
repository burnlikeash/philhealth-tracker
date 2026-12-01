@extends('layouts.app', ['title' => 'Create User'])

@section('content')
<div class="max-w-lg bg-white p-6 rounded-lg border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Create New User</h1>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password (min 8 chars)</label>
            <input type="password" name="password" required
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded border-slate-300 mr-2">
            <label for="is_active" class="text-sm text-slate-700">Active account</label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">
                Save User
            </button>
            <a href="{{ route('users.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Cancel</a>
        </div>
    </form>
</div>
@endsection