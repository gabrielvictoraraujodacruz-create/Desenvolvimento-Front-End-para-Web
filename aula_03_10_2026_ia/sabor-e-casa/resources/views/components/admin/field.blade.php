@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'rows' => 3])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
            {{ $attributes->except('class')->merge(['class' => 'input resize-y']) }}
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erro" @enderror>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
            {{ $attributes->except('class')->merge(['class' => 'input']) }}
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erro" @enderror>
    @endif
    @if ($hint)
        <p class="mt-1.5 text-[13px] text-muted">{{ $hint }}</p>
    @endif
    <x-input-error :for="$name" />
</div>
