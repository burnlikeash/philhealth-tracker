@extends('layouts.app', ['title' => 'Import Claims from Excel'])

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-lg border border-slate-200 space-y-5">
    <div>
        <h1 class="text-xl font-bold text-slate-900">Import Claims from Excel</h1>
        <p class="text-sm text-slate-500 mt-1">
            Upload an <code>.xlsx</code>, <code>.xls</code>, or <code>.csv</code> file with headers in row 1.
        </p>
    </div>

    <div class="bg-slate-50 border border-slate-200 rounded p-3 text-xs text-slate-700 space-y-1">
        <div class="font-semibold text-slate-800">Expected Column Headers (Row 1):</div>
        <div><code>transaction_number</code>, <code>first_name</code>, <code>middle_name</code>, <code>last_name</code>, <code>admission_date</code>, <code>discharge_date</code>, <code>department</code>, <code>process_stage</code>, <code>remarks</code></div>
        <div class="text-slate-500">Dates can be Excel date cells, <code>MM/DD/YYYY</code>, or <code>YYYY-MM-DD</code>. Blank <code>process_stage</code> defaults to <code>For Filing</code>. If <code>transmitted_at</code> is filled, the claim is marked <code>Transmitted</code> with that date.</div>
    </div>

    @if (session('skipped_rows'))
        <div class="p-3 rounded bg-amber-50 border border-amber-200 text-amber-900 text-xs">
            <div class="font-semibold mb-1">Skipped Rows:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach (session('skipped_rows') as $skipped)
                    <li>{{ $skipped }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('claims.import.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Select Excel / CSV File</label>
            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required
                   class="block w-full text-sm text-slate-700 border border-slate-300 rounded p-2">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">
                Import Claims
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900">Back to Dashboard</a>
        </div>
    </form>
</div>
@endsection