@props(['recipe'])

<section aria-labelledby="preparo" x-data="checklist('steps-{{ $recipe->id }}')" {{ $attributes }}>
    <p class="eyebrow" data-print-hidden>Passo a passo</p>
    <h2 id="preparo" class="mt-1 font-serif text-3xl">Modo de preparo</h2>

    <ol class="mt-8 space-y-4">
        @foreach ($recipe->steps() as $index => $step)
            <li id="etapa-{{ $index + 1 }}" class="print-avoid-break scroll-mt-28">
                <div class="flex gap-5 rounded-2xl border border-line bg-white p-5 transition sm:gap-6 sm:p-7"
                    x-bind:class="isChecked({{ $index }}) && 'opacity-60'">
                    <button type="button" x-on:click="toggle({{ $index }})"
                        x-bind:aria-pressed="isChecked({{ $index }}).toString()"
                        aria-label="Marcar etapa {{ $index + 1 }} como concluída"
                        class="flex size-11 shrink-0 items-center justify-center rounded-full border border-brand/30 font-serif text-lg text-brand transition hover:bg-brand-soft"
                        x-bind:class="isChecked({{ $index }}) && 'bg-brand text-white border-brand hover:bg-brand'">
                        <span x-show="!isChecked({{ $index }})">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <svg x-show="isChecked({{ $index }})" x-cloak viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    </button>
                    <span class="print-only font-serif text-lg text-brand">{{ $index + 1 }}.</span>
                    <div class="min-w-0 flex-1 pt-1.5">
                        @if ($step['title'])
                            <h3 class="font-serif text-xl leading-snug">{{ $step['title'] }}</h3>
                        @endif
                        <p @class(['prose-recipe', 'mt-2' => $step['title']])>{!! nl2br(e($step['text'])) !!}</p>
                    </div>
                </div>
            </li>
        @endforeach
    </ol>
</section>
