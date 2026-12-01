<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Department;
use App\Models\ProcessStage;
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

        Claim::create([
            'transaction_number' => trim($validated['transaction_number']),
            'first_name' => trim($validated['first_name']),
            'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
            'last_name' => trim($validated['last_name']),
            'admission_date' => $validated['admission_date'],
            'discharge_date' => $validated['discharge_date'],
            'department_id' => $department->id,
            'process_stage_id' => $stage->id,
            'is_transmitted' => strcasecmp($stage->name, 'Transmitted') === 0,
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

        $claim->update([
            'transaction_number' => trim($validated['transaction_number']),
            'first_name' => trim($validated['first_name']),
            'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
            'last_name' => trim($validated['last_name']),
            'admission_date' => $validated['admission_date'],
            'discharge_date' => $validated['discharge_date'],
            'department_id' => $department->id,
            'process_stage_id' => $stage->id,
            'is_transmitted' => strcasecmp($stage->name, 'Transmitted') === 0,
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

            $claim->update([
                'process_stage_id' => $nextStage->id,
                'is_transmitted' => strcasecmp($nextStage->name, 'Transmitted') === 0,
            ]);

            return back()->with('status', "Claim {$claim->transaction_number} moved to {$nextStage->name}.");
        }

        return back()->with('status', "Claim {$claim->transaction_number} is already at the final stage.");
    }
}