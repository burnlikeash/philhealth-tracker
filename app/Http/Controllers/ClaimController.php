<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Department;
use App\Models\ProcessStage;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(): RedirectResponse
    {
        // Claims list & filtering live on the dashboard route; Module 4 expands filtering/sorting
        return redirect()->route('dashboard');
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $stages = ProcessStage::orderBy('sort_order')->orderBy('name')->get();

        return view('claims.create', compact('departments', 'stages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_number' => ['required', 'string', 'max:100', 'unique:claims,transaction_number'],
            'first_name' => ['required', 'string', 'max:120'],
            'middle_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'admission_date' => ['required', 'date'],
            'discharge_date' => ['required', 'date', 'after_or_equal:admission_date'],
            'department_input' => ['required', 'string', 'max:120'],
            'process_stage_input' => ['required', 'string', 'max:120'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $department = $this->resolveDepartment($validated['department_input']);
        $stage = $this->resolveProcessStage($validated['process_stage_input']);
        $isTransmitted = strcasecmp($stage->name, 'Transmitted') === 0;

        if ($transmittedDate !== null && strcasecmp($stage->name, 'Transmitted') !== 0) {
                $stage = $this->resolveProcessStage('Transmitted');
        }

        Claim::create([
            'transaction_number' => trim($validated['transaction_number']),
            'first_name' => trim($validated['first_name']),
            'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
            'last_name' => trim($validated['last_name']),
            'admission_date' => $validated['admission_date'],
            'discharge_date' => $validated['discharge_date'],
            'department_id' => $department->id,
            'process_stage_id' => $stage->id,
            'is_transmitted' => $isTransmitted,
            'transmitted_at' => $isTransmitted ? now()->toDateString() : null,
            'remarks' => $validated['remarks'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Claim logged successfully.');
    }

    public function show(Claim $claim): View
    {
        $claim->load(['department', 'processStage', 'creator', 'auditLogs.user']);

        return view('claims.show', compact('claim'));
    }

    public function edit(Claim $claim): View
    {
        $departments = Department::orderBy('name')->get();
        $stages = ProcessStage::orderBy('sort_order')->orderBy('name')->get();

        return view('claims.edit', compact('claim', 'departments', 'stages'));
    }

    public function update(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('claims', 'transaction_number')->ignore($claim->id),
            ],
            'first_name' => ['required', 'string', 'max:120'],
            'middle_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'admission_date' => ['required', 'date'],
            'discharge_date' => ['required', 'date', 'after_or_equal:admission_date'],
            'department_input' => ['required', 'string', 'max:120'],
            'process_stage_input' => ['required', 'string', 'max:120'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $department = $this->resolveDepartment($validated['department_input']);
        $stage = $this->resolveProcessStage($validated['process_stage_input']);
        $isTransmitted = strcasecmp($stage->name, 'Transmitted') === 0;

        $claim->update([
            'transaction_number' => trim($validated['transaction_number']),
            'first_name' => trim($validated['first_name']),
            'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
            'last_name' => trim($validated['last_name']),
            'admission_date' => $validated['admission_date'],
            'discharge_date' => $validated['discharge_date'],
            'department_id' => $department->id,
            'process_stage_id' => $stage->id,
            'is_transmitted' => $isTransmitted,
            'transmitted_at' => $isTransmitted
                ? ($claim->transmitted_at ?? now()->toDateString())
                : null,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Claim updated successfully.');
    }

    public function destroy(Claim $claim): RedirectResponse
    {
        $claim->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Claim deleted.');
    }

    private function resolveDepartment(string $rawName): Department
    {
        $clean = trim($rawName);

        // Keep standard acronyms uppercase when short, otherwise title case
        $formatted = mb_strlen($clean) <= 5 ? strtoupper($clean) : ucwords(mb_strtolower($clean));

        $existing = Department::whereRaw('LOWER(name) = ?', [mb_strtolower($formatted)])->first();

        return $existing ?? Department::create(['name' => $formatted]);
    }

    private function resolveProcessStage(string $rawName): ProcessStage
    {
        $clean = trim($rawName);
        $formatted = ucwords(mb_strtolower($clean));

        $existing = ProcessStage::whereRaw('LOWER(name) = ?', [mb_strtolower($formatted)])->first();

        if ($existing) {
            return $existing;
        }

        $nextOrder = ((int) ProcessStage::max('sort_order')) + 1;

        return ProcessStage::create([
            'name' => $formatted,
            'sort_order' => $nextOrder,
        ]);
    }

    public function advanceStage(Claim $claim): RedirectResponse
    {
        $orderedStages = ProcessStage::orderBy('sort_order')->orderBy('id')->get();
        $currentIndex = $orderedStages->search(fn (ProcessStage $s) => $s->id === $claim->process_stage_id);

        if ($currentIndex !== false && $currentIndex + 1 < $orderedStages->count()) {
            $nextStage = $orderedStages->get($currentIndex + 1);
            $isTransmitted = strcasecmp($nextStage->name, 'Transmitted') === 0;

            $claim->update([
                'process_stage_id' => $nextStage->id,
                'is_transmitted' => $isTransmitted,
                'transmitted_at' => $isTransmitted
                    ? ($claim->transmitted_at ?? now()->toDateString())
                    : null,
            ]);

            return back()->with('status', "Claim {$claim->transaction_number} moved to {$nextStage->name}.");
        }

        return back()->with('status', "Claim {$claim->transaction_number} is already at the final stage.");
    }

    public function showImportForm(): View
    {
        return view('claims.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $filePath = $request->file('excel_file')->getRealPath();
        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return back()->withErrors(['excel_file' => 'The uploaded file has no data rows below the header.']);
        }

        // Normalize header row (row 1)
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);
        $colIndex = array_flip($headers);

        $requiredCols = ['transaction_number', 'first_name', 'last_name', 'admission_date', 'discharge_date', 'department'];
        foreach ($requiredCols as $col) {
            if (! array_key_exists($col, $colIndex)) {
                return back()->withErrors([
                    'excel_file' => "Missing required column header: {$col}",
                ]);
            }
        }

        $importedCount = 0;
        $skippedRows = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNum = $i + 1;

            $txNumber = trim((string) ($row[$colIndex['transaction_number']] ?? ''));
            $firstName = trim((string) ($row[$colIndex['first_name']] ?? ''));
            $lastName = trim((string) ($row[$colIndex['last_name']] ?? ''));
            $middleName = isset($colIndex['middle_name']) ? trim((string) ($row[$colIndex['middle_name']] ?? '')) : '';
            $deptRaw = trim((string) ($row[$colIndex['department']] ?? ''));
            $stageRaw = isset($colIndex['process_stage']) ? trim((string) ($row[$colIndex['process_stage']] ?? '')) : '';
            $remarks = isset($colIndex['remarks']) ? trim((string) ($row[$colIndex['remarks']] ?? '')) : '';

            $rawAdmission = $row[$colIndex['admission_date']] ?? null;
            $rawDischarge = $row[$colIndex['discharge_date']] ?? null;

            // Optional transmitted date column (supports either "transmitted_at" or "date_transmitted")
            $transmittedCol = $colIndex['transmitted_at'] ?? ($colIndex['date_transmitted'] ?? null);
            $rawTransmitted = $transmittedCol !== null ? ($row[$transmittedCol] ?? null) : null;

            // Skip completely empty trailing rows
            if ($txNumber === '' && $firstName === '' && $lastName === '' && $rawAdmission === null && $rawDischarge === null) {
                continue;
            }

            if ($txNumber === '' || $firstName === '' || $lastName === '' || $deptRaw === '') {
                $skippedRows[] = "Row {$rowNum}: Missing required text fields.";
                continue;
            }

            if (Claim::where('transaction_number', $txNumber)->exists()) {
                $skippedRows[] = "Row {$rowNum}: Duplicate transaction number ({$txNumber}).";
                continue;
            }

            $admissionDate = $this->parseSpreadsheetDate($rawAdmission);
            $dischargeDate = $this->parseSpreadsheetDate($rawDischarge);

            if (! $admissionDate || ! $dischargeDate) {
                $skippedRows[] = "Row {$rowNum}: Invalid admission or discharge date.";
                continue;
            }

            if ($dischargeDate->lt($admissionDate)) {
                $skippedRows[] = "Row {$rowNum}: Discharge date is earlier than admission date.";
                continue;
            }

            $department = $this->resolveDepartment($deptRaw);
            $stage = $this->resolveProcessStage($stageRaw !== '' ? $stageRaw : 'For Filing');

            Claim::create([
                'transaction_number' => $txNumber,
                'first_name' => $firstName,
                'middle_name' => $middleName !== '' ? $middleName : null,
                'last_name' => $lastName,
                'admission_date' => $admissionDate->format('Y-m-d'),
                'discharge_date' => $dischargeDate->format('Y-m-d'),
                'department_id' => $department->id,
                'process_stage_id' => $stage->id,
                'is_transmitted' => strcasecmp($stage->name, 'Transmitted') === 0,
                'remarks' => $remarks !== '' ? $remarks : null,
                'created_by' => Auth::id(),
            ]);

            $importedCount++;
        }

        $message = "Imported {$importedCount} claim(s).";
        if (! empty($skippedRows)) {
            return redirect()
                ->route('claims.import.form')
                ->with('status', $message)
                ->with('skipped_rows', $skippedRows);
        }

        return redirect()
            ->route('dashboard')
            ->with('status', $message);
    }

    private function parseSpreadsheetDate(mixed $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->startOfDay();
            } catch (\Throwable) {
                return null;
            }
        }

        $str = trim((string) $value);

        foreach (['m/d/Y', 'n/j/Y', 'Y-m-d', 'Y/m/d', 'm-d-Y'] as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $str);
                if ($parsed !== false) {
                    return $parsed->startOfDay();
                }
            } catch (\Throwable) {
                // Try next format
            }
        }

        try {
            return Carbon::parse($str)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

}