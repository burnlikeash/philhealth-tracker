@php
    $currentDept = old('department_input', optional(optional($claim ?? null)->department)->name ?? '');
    $currentStage = old('process_stage_input', optional(optional($claim ?? null)->processStage)->name ?? 'For Filing');
    $deptNames = $departments->pluck('name')->values();
    $stageNames = $stages->pluck('name')->values();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-base font-bold text-slate-900 mb-1.5">Transaction Number</label>
        <input type="text" name="transaction_number"
               value="{{ old('transaction_number', $claim->transaction_number ?? '') }}" required
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
    </div>

    <div>
        <label class="block text-base font-bold text-slate-900 mb-1.5">First Name</label>
        <input type="text" name="first_name"
               value="{{ old('first_name', $claim->first_name ?? '') }}" required
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
    </div>

    <div>
        <label class="block text-base font-bold text-slate-900 mb-1.5">Last Name</label>
        <input type="text" name="last_name"
               value="{{ old('last_name', $claim->last_name ?? '') }}" required
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
    </div>

    <div class="md:col-span-2">
        <label class="block text-base font-bold text-slate-900 mb-1.5">Middle Name (Optional)</label>
        <input type="text" name="middle_name"
               value="{{ old('middle_name', $claim->middle_name ?? '') }}"
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
    </div>

    <div>
        <label class="block text-base font-bold text-slate-900 mb-1.5">Admission Date</label>
        <input type="date" name="admission_date"
               value="{{ old('admission_date', isset($claim) ? $claim->admission_date->format('Y-m-d') : '') }}" required
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
        @if (isset($claim) && $claim->admission_date)
            <p class="text-sm font-medium text-slate-700 mt-1.5">Saved date: {{ $claim->admission_date->format('m/d/Y') }}</p>
        @endif
    </div>

    <div>
        <label class="block text-base font-bold text-slate-900 mb-1.5">Discharge Date</label>
        <input type="date" name="discharge_date"
               value="{{ old('discharge_date', isset($claim) ? $claim->discharge_date->format('Y-m-d') : '') }}" required
               class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">
        @if (isset($claim) && $claim->discharge_date)
            <p class="text-sm font-medium text-slate-700 mt-1.5">Saved date: {{ $claim->discharge_date->format('m/d/Y') }}</p>
        @endif
    </div>

    {{-- Department Combo-Box --}}
    <div class="relative" data-combobox data-options='@json($deptNames)'>
        <label class="block text-base font-bold text-slate-900 mb-1.5">
            Department <span class="text-sm font-normal text-slate-700">(pick from list or type new)</span>
        </label>
        <div class="flex">
            <input type="text" name="department_input" autocomplete="off"
                   value="{{ $currentDept }}" placeholder="OPD, ER, BUCAS or type new" required
                   class="w-full rounded-l-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900"
                   data-combobox-input>
            <button type="button" data-combobox-toggle aria-label="Show department list"
                    class="px-4 border-2 border-l-0 border-slate-400 rounded-r-lg bg-slate-100 hover:bg-slate-200 text-slate-900 text-base font-bold">
                ▼
            </button>
        </div>
        <div data-combobox-menu
             class="hidden absolute z-20 mt-1 w-full bg-white border-2 border-slate-400 rounded-lg shadow-lg max-h-56 overflow-y-auto text-base">
        </div>
    </div>

    {{-- Process Stage Combo-Box --}}
    <div class="relative" data-combobox data-options='@json($stageNames)'>
        <label class="block text-base font-bold text-slate-900 mb-1.5">
            Process Stage <span class="text-sm font-normal text-slate-700">(pick from list or type new)</span>
        </label>
        <div class="flex">
            <input type="text" name="process_stage_input" autocomplete="off"
                   value="{{ $currentStage }}" placeholder="For Filing, For Transmittal, For Scanning, Transmitted" required
                   class="w-full rounded-l-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900"
                   data-combobox-input>
            <button type="button" data-combobox-toggle aria-label="Show process stage list"
                    class="px-4 border-2 border-l-0 border-slate-400 rounded-r-lg bg-slate-100 hover:bg-slate-200 text-slate-900 text-base font-bold">
                ▼
            </button>
        </div>
        <div data-combobox-menu
             class="hidden absolute z-20 mt-1 w-full bg-white border-2 border-slate-400 rounded-lg shadow-lg max-h-56 overflow-y-auto text-base">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-base font-bold text-slate-900 mb-1.5">Remarks (Optional)</label>
        <textarea name="remarks" rows="3"
                  class="w-full rounded-lg border-2 border-slate-400 bg-white px-4 py-3 text-base text-slate-900">{{ old('remarks', $claim->remarks ?? '') }}</textarea>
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
                item.className = 'w-full text-left px-4 py-3 hover:bg-blue-100 text-slate-950 font-medium border-b border-slate-100 last:border-b-0 block';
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