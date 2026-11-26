@props(['user'])

@php
    $url = $user->profile?->avatarUrl();
@endphp

@if ($url)
    <img src="{{ $url }}" alt="" {{ $attributes->merge(['class' => 'rounded-full object-cover ring-1 ring-line']) }} width="40" height="40" loading="lazy" decoding="async">
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-full bg-brand-soft text-[13px] font-semibold text-brand ring-1 ring-line']) }} aria-hidden="true">{{ $user->initials() }}</span>
@endif
