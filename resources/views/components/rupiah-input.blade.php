@props([
    'name',
    'id' => null,
    'value' => null,
    'placeholder' => 'Contoh: 5.000.000',
    'inputClass' => 'text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2',
    'wrapperClass' => 'w-full',
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    $initialRaw = '';
    if ($value !== null && $value !== '') {
        if (is_numeric($value)) {
            $initialRaw = (string) ((int) round((float) $value));
        } else {
            $initialRaw = preg_replace('/[^0-9]/', '', (string) $value);
        }
    }
    $initialFormatted = $initialRaw !== '' ? number_format((int) $initialRaw, 0, ',', '.') : '';
@endphp

<div class="{{ $wrapperClass }}"
     x-data="{
         raw: '{{ $initialRaw }}',
         formatted: '{{ $initialFormatted }}',
         formatNumber(digits) {
             if (!digits) return '';
             return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
         },
         handleInput(event) {
             let digits = (event.target.value || '').replace(/[^0-9]/g, '');
             if (digits.length > 1) {
                 digits = digits.replace(/^0+/, '') || '0';
             }
             this.raw = digits;
             this.formatted = this.formatNumber(digits);
             event.target.value = this.formatted;
         },
         shortLabel() {
             if (!this.raw) return '';
             const num = Number(this.raw);
             if (!Number.isFinite(num) || num <= 0) return '';
             const fmtShort = (val, unit) => {
                 const s = (Math.round(val * 100) / 100).toString().replace('.', ',');
                 return `${s} ${unit}`;
             };
             if (num >= 1_000_000_000) return fmtShort(num / 1_000_000_000, 'Miliar');
             if (num >= 1_000_000) return fmtShort(num / 1_000_000, 'Juta');
             if (num >= 1_000) return fmtShort(num / 1_000, 'Ribu');
             return `${num} Rupiah`;
         }
     }">
    <input type="hidden" name="{{ $name }}" :value="raw">
    <div class="relative">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-bold text-slate-500">
            Rp
        </span>
        <input type="text"
               id="{{ $inputId }}"
               x-model="formatted"
               @input="handleInput($event)"
               inputmode="numeric"
               autocomplete="off"
               {{ $required ? 'required' : '' }}
               placeholder="{{ $placeholder }}"
               class="w-full pl-9 pr-3 font-mono tracking-wide {{ $inputClass }}">
    </div>
    <p x-show="raw !== ''" x-cloak class="mt-1 text-[11px] font-semibold text-teal-700">
        Terbaca: <span class="font-mono">Rp <span x-text="formatted"></span></span>
        <span x-show="shortLabel() !== ''" class="text-slate-500 font-normal">
            (<span x-text="shortLabel()"></span>)
        </span>
    </p>
</div>

