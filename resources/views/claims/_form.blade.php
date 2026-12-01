@php
    $currentDept = old('department_input', optional(optional($claim ?? null)->department)->name ?? '');
    $currentStage = old('process_stage_input', optional(optional($claim ?? null)->processStage)->name ?? 'For Filing');
    $deptNames = $departments->pluck('name')->values();
    $stageNames = $stages->pluck('name')->values();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Transaction Number</label>
        <input type="text" name="transaction_number"
               value="{{ old('transaction_number', $claim->transaction_number ?? '') }}" required
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
        <input type="text" name="first_name"
               value="{{ old('first_name', $claim->first_name ?? '') }}" required
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
        <input type="text" name="last_name"
               value="{{ old('last_name', $claim->last_name ?? '') }}" required
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Middle Name (Optional)</label>
        <input type="text" name="middle_name"
               value="{{ old('middle_name', $claim->middle_name ?? '') }}"
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Admission Date</label>
        <input type="date" name="admission_date"
               value="{{ old('admission_date', isset($claim) ? $claim->admission_date->format('Y-m-d') : '') }}" required
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        @if (isset($claim) && $claim->admission_date)
            <p class="text-xs text-slate-400 mt-1">Current: {{ $claim->admission_date->format('m/d/Y') }}</p>
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Discharge Date</label>
        <input type="date" name="discharge_date"
               value="{{ old('discharge_date', isset($claim) ? $claim->discharge_date->format('Y-m-d') : '') }}" required
               class="w-full rounded border-slate-300 border px-3 py-2 text-sm">
        @if (isset($claim) && $claim->discharge_date)
            <p class="text-xs text-slate-400 mt-1">Current: {{ $claim->discharge_date->format('m/d/Y') }}</p>
        @endif
    </div>

    {{-- Department Combo-Box (Dropdown + Raw Input) --}}
    <div class="relative" data-combobox data-options='@json($deptNames)'>
        <label class="block text-sm font-medium text-slate-700 mb-1">
            Department <span class="text-xs text-slate-400">(click list or type new)</span>
        </label>
        <div class="flex">
            <input type="text" name="department_input" autocomplete="off"
                   value="{{ $currentDept }}" placeholder="OPD, ER, BUCAS or custom" required
                   class="w-full rounded-l border-slate-300 border px-3 py-2 text-sm"
                   data-combobox-input>
            <button type="button" data-combobox-toggle aria-label="Toggle departments"
                    class="px-2.5 border border-l-0 border-slate-300 rounded-r bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs">
                ▼
            </button>
        </div>
        <div data-combobox-menu
             class="hidden absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded shadow-md max-h-48 overflow-y-auto text-sm">
        </div>
    </div>

    {{-- Process Stage Combo-Box (Dropdown + Raw Input) --}}
    <div class="relative" data-combobox data-options='@json($stageNames)'>
        <label class="block text-sm font-medium text-slate-700 mb-1">
            Claim Process Stage <span class="text-xs text-slate-400">(click list or type new)</span>
        </label>
        <div class="flex">
            <input type="text" name="process_stage_input" autocomplete="off"
                   value="{{ $currentStage }}" placeholder="For Filing, For Transmittal, For Scanning, Transmitted" required
                   class="w-full rounded-l border-slate-300 border px-3 py-2 text-sm"
                   data-combobox-input>
            <button type="button" data-combobox-toggle aria-label="Toggle process stages"
                    class="px-2.5 border border-l-0 border-slate-300 rounded-r bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs">
                ▼
            </button>
        </div>
        <div data-combobox-menu
             class="hidden absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded shadow-md max-h-48 overflow-y-auto text-sm">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Remarks (Optional)</label>
        <textarea name="remarks" rows="2" class="w-full rounded border-slate-300 border px-3 py-2 text-sm">{{ old('remarks', $claim->remarks ?? '') }}</textarea>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-combobox]').forEach((box) => {
        const options = JSON.parse(box.dataset.options || '[]');
        const input = box.querySelector('[data-combobox-input]');
        const toggle = box.querySelector('[data-combobox-toggle]');
        const menu = box.querySelector('[data-combobox-menu]');

        function renderList(filterText = '', showAll = false) {
            const needle = filterText.trim().toLowerCase();
            const matches = showAll || needle === ''
                ? options
                : options.filter((opt) => opt.toLowerCase().includes(needle));

            const listToShow = matches.length > 0 ? matches : options;
            menu.innerHTML = '';

            listToShow.forEach((opt) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'w-full text-left px-3 py-2 hover:bg-blue-50 text-slate-800 block';
                item.textContent = opt;
                item.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    input.value = opt;
                    menu.classList.add('hidden');
                });
                menu.appendChild(item);
            });

            menu.classList.toggle('hidden', listToShow.length === 0);
        }

        input.addEventListener('focus', () => renderList('', true));
        input.addEventListener('click', () => renderList('', true));
        input.addEventListener('input', () => renderList(input.value, false));
        input.addEventListener('blur', () => setTimeout(() => menu.classList.add('hidden'), 120));

        toggle.addEventListener('click', () => {
            if (menu.classList.contains('hidden')) {
                input.focus();
                renderList('', true);
            } else {
                menu.classList.add('hidden');
            }
        });
    });
});
</script>