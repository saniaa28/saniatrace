@php
    $initialItems = old('items', $existingItems ?? [
        ['description' => '', 'quantity' => 1, 'unit' => 'crates', 'weight_kg' => ''],
    ]);
    if (empty($initialItems)) {
        $initialItems = [['description' => '', 'quantity' => 1, 'unit' => 'crates', 'weight_kg' => '']];
    }
@endphp

<div class="pt-6 border-t border-slate-200">
    <div class="flex items-center justify-between mb-3">
        <div>
            <h3 class="font-heading font-bold text-sm text-midnight">Cargo Manifest Line Items</h3>
            <p class="text-xs text-slate-500">Attach at least one cargo item line for manifest compliance.</p>
        </div>
        <button type="button" id="add-shipment-item" class="inline-flex items-center px-3 py-1.5 bg-slate-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-slate-700 transition shadow-xs">
            + Add Cargo Item
        </button>
    </div>

    <x-input-error class="mb-3" :messages="$errors->get('items')" />

    <div id="shipment-items-container" class="space-y-3">
        @foreach ($initialItems as $index => $item)
            <div class="shipment-item-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3.5 bg-cloud-white rounded-lg border border-slate-200 items-start">
                <div class="sm:col-span-5">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cargo Description</label>
                    <input type="text"
                           name="items[{{ $index }}][description]"
                           value="{{ $item['description'] ?? '' }}"
                           required
                           placeholder="e.g. Semiconductor Modules"
                           class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                    <x-input-error class="mt-1" :messages="$errors->get('items.' . $index . '.description')" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Quantity</label>
                    <input type="number"
                           min="1"
                           name="items[{{ $index }}][quantity]"
                           value="{{ $item['quantity'] ?? 1 }}"
                           required
                           class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                    <x-input-error class="mt-1" :messages="$errors->get('items.' . $index . '.quantity')" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit</label>
                    <input type="text"
                           name="items[{{ $index }}][unit]"
                           value="{{ $item['unit'] ?? 'crates' }}"
                           required
                           placeholder="crates / pallets"
                           class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                    <x-input-error class="mt-1" :messages="$errors->get('items.' . $index . '.unit')" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weight (kg)</label>
                    <input type="number"
                           step="0.01"
                           min="0.01"
                           name="items[{{ $index }}][weight_kg]"
                           value="{{ $item['weight_kg'] ?? '' }}"
                           required
                           placeholder="1250.00"
                           class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono" />
                    <x-input-error class="mt-1" :messages="$errors->get('items.' . $index . '.weight_kg')" />
                </div>

                <div class="sm:col-span-1 flex sm:justify-end sm:pt-6">
                    <button type="button" class="remove-shipment-item text-xs font-semibold text-coral-red hover:text-red-700 px-2 py-1 transition">
                        Remove
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('shipment-items-container');
        const addBtn = document.getElementById('add-shipment-item');
        if (!container || !addBtn) return;

        let nextIndex = {{ count($initialItems) }};

        function updateRemoveButtons() {
            const rows = container.querySelectorAll('.shipment-item-row');
            rows.forEach((row) => {
                const btn = row.querySelector('.remove-shipment-item');
                if (btn) {
                    btn.disabled = rows.length <= 1;
                    btn.classList.toggle('opacity-30', rows.length <= 1);
                    btn.classList.toggle('cursor-not-allowed', rows.length <= 1);
                }
            });
        }

        addBtn.addEventListener('click', function () {
            const idx = nextIndex++;
            const row = document.createElement('div');
            row.className = 'shipment-item-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3.5 bg-cloud-white rounded-lg border border-slate-200 items-start';
            row.innerHTML = `
                <div class="sm:col-span-5">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cargo Description</label>
                    <input type="text" name="items[${idx}][description]" required placeholder="Cargo line item description" class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Quantity</label>
                    <input type="number" min="1" value="1" name="items[${idx}][quantity]" required class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit</label>
                    <input type="text" value="crates" name="items[${idx}][unit]" required class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weight (kg)</label>
                    <input type="number" step="0.01" min="0.01" name="items[${idx}][weight_kg]" required class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono" />
                </div>
                <div class="sm:col-span-1 flex sm:justify-end sm:pt-6">
                    <button type="button" class="remove-shipment-item text-xs font-semibold text-coral-red hover:text-red-700 px-2 py-1 transition">Remove</button>
                </div>
            `;
            container.appendChild(row);
            updateRemoveButtons();
        });

        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-shipment-item')) {
                const rows = container.querySelectorAll('.shipment-item-row');
                if (rows.length > 1) {
                    e.target.closest('.shipment-item-row').remove();
                    updateRemoveButtons();
                }
            }
        });

        updateRemoveButtons();
    });
</script>
