@props(['url', 'title', 'text' => ''])

<button type="button" x-data="shareButton(@js($url), @js($title), @js($text))" x-on:click="share()"
    {{ $attributes->merge(['class' => 'btn btn-ghost']) }} data-print-hidden>
    <x-icon name="share" class="size-[18px]" x-show="!copied" />
    <x-icon name="check" class="size-[18px] text-success" x-show="copied" x-cloak />
    <span x-text="copied ? 'Link copiado' : 'Compartilhar'">Compartilhar</span>
</button>
