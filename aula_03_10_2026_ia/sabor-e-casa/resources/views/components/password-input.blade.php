@props(['name', 'id' => null, 'autocomplete' => 'current-password', 'bag' => 'default'])

@php($id ??= $name)

<div class="relative" x-data="{ show: false }">
    <input id="{{ $id }}" name="{{ $name }}" x-bind:type="show ? 'text' : 'password'" type="password" autocomplete="{{ $autocomplete }}" required
        {{ $attributes->merge(['class' => 'input pr-12']) }}
        @error($name, $bag) aria-invalid="true" aria-describedby="{{ $name }}-erro" @enderror>
    <button type="button" x-on:click="show = !show" class="absolute right-1.5 top-1/2 inline-flex size-9 -translate-y-1/2 items-center justify-center rounded-full text-muted hover:bg-surface hover:text-ink"
        x-bind:aria-label="show ? 'Ocultar senha' : 'Mostrar senha'" aria-label="Mostrar senha" x-bind:aria-pressed="show.toString()">
        <x-icon name="eye" class="size-[18px]" />
    </button>
</div>
