<div>
    @if ($subscribed)
        <div class="flex items-start gap-3 rounded-2xl bg-success-soft px-5 py-4 text-sm text-success animate-fade-in" role="status">
            <x-icon name="check" class="mt-0.5 size-5" />
            <p><strong class="font-semibold">Inscrição confirmada.</strong> Em breve você recebe a primeira seleção de receitas.</p>
        </div>
    @else
        <form wire:submit="subscribe" @class([
            'flex flex-col gap-3 sm:flex-row' => $variant === 'section',
            'flex flex-col gap-2 min-[420px]:flex-row' => $variant === 'compact',
        ]) novalidate>
            <div class="flex-1">
                <label for="newsletter-{{ $variant }}" class="sr-only">Seu e-mail</label>
                <input id="newsletter-{{ $variant }}" type="email" wire:model="email" placeholder="seu@email.com" autocomplete="email" required
                    @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror
                    @class(['input rounded-full', 'h-14 px-6' => $variant === 'section', 'h-12' => $variant === 'compact'])>
            </div>
            {{-- honeypot --}}
            <div class="hidden" aria-hidden="true">
                <label>Empresa <input type="text" wire:model="company" tabindex="-1" autocomplete="off"></label>
            </div>
            <button type="submit" wire:loading.attr="disabled" @class(['btn btn-primary', 'h-14 px-8' => $variant === 'section'])>
                <span wire:loading.remove wire:target="subscribe">Inscrever</span>
                <span wire:loading wire:target="subscribe">Enviando…</span>
            </button>
        </form>
        <x-input-error for="email" />
    @endif
</div>
