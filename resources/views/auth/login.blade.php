@extends('layouts.app', ['title' => 'Login - PhilHealth Tracker'])

@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
    <h1 class="text-xl font-bold text-slate-900 mb-1">PhilHealth Claims Tracker</h1>
    <p class="text-sm text-slate-500 mb-6">Sign in with your username or email address.</p>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Username or Email</label>
            <input type="text" name="login" value="{{ old('login') }}" required autofocus
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 mr-2">
            <label for="remember" class="text-sm text-slate-600">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded text-sm">
            Sign In
        </button>
    </form>
</div>
@endsection