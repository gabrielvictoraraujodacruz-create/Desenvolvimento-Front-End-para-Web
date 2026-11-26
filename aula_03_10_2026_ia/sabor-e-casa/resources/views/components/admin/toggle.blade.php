@props(['on' => false, 'label'])

<button type="button" role="switch" aria-checked="{{ $on ? 'true' : 'false' }}" aria-label="{{ $label }}"
    {{ $attributes->merge(['class' => 'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition '.($on ? 'bg-brand' : 'bg-surface-strong')]) }}
    wire:loading.attr="disabled">
    <span class="inline-block size-5 rounded-full bg-white shadow-sm transition {{ $on ? 'translate-x-[22px]' : 'translate-x-0.5' }}"></span>
</button>
