@extends('layouts.app', ['title' => 'Log PhilHealth Claim'])

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-lg border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Log New Claim</h1>

    <form method="POST" action="{{ route('claims.store') }}" class="space-y-5">
        @csrf
        @include('claims._form')

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">
                Save Claim
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900">Cancel</a>
        </div>
    </form>
</div>
@endsection