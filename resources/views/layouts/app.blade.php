<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PhilHealth Tracker' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            font-size: 17px;
        }
        body {
            background-color: #ffffff;
            color: #0f172a;
            line-height: 1.6;
        }
        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid #1d4ed8;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="bg-white text-slate-900 min-h-screen">
    @auth
        <nav class="bg-white border-b-2 border-slate-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="font-bold text-lg text-slate-900 px-3 py-2 rounded hover:bg-slate-100">
                        PhilHealth Tracker
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="text-base font-medium text-slate-800 hover:bg-slate-100 px-3 py-2 rounded">
                        Dashboard
                    </a>
                    <a href="{{ route('claims.create') }}"
                       class="text-base font-semibold bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded">
                        + Log Claim
                    </a>
                    <a href="{{ route('claims.import.form') }}"
                       class="text-base font-medium text-slate-800 hover:bg-slate-100 px-3 py-2 rounded">
                        Import Excel
                    </a>
                    <a href="{{ route('users.index') }}"
                       class="text-base font-medium text-slate-800 hover:bg-slate-100 px-3 py-2 rounded">
                        Users
                    </a>
                    <a href="{{ route('audit-logs.index') }}"
                       class="text-base font-medium text-slate-800 hover:bg-slate-100 px-3 py-2 rounded">
                        Audit Log
                    </a>

                    <a href="{{ route('reports.transmitted') }}"
                        class="text-base font-medium text-slate-800 hover:bg-slate-100 px-3 py-2 rounded">
                        Transmitted Report
                    </a>

                </div>

                <div class="flex items-center gap-4">
                    <span class="text-base font-medium text-slate-800">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-base font-medium px-4 py-2 rounded border-2 border-slate-400 bg-white hover:bg-slate-100 text-slate-900">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
        @if (session('status'))
            <div class="mb-5 p-4 rounded-lg bg-emerald-50 border-2 border-emerald-600 text-emerald-950 text-base font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 border-2 border-red-600 text-red-950 text-base">
                <div class="font-bold mb-1">Please check the following:</div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>