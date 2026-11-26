@props(['for', 'bag' => 'default'])

@error($for, $bag)
    <p {{ $attributes->merge(['class' => 'input-error']) }} id="{{ str_replace(['.', '[', ']'], '-', $for) }}-erro" role="alert">{{ $message }}</p>
@enderror
