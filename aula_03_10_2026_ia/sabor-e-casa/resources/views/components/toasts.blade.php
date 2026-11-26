{{-- Notificações. Mensagens de sessão ("toast") e eventos Livewire caem aqui. --}}
<div x-data x-init="@if (session('toast')) $nextTick(() => $store.toasts.push(@js(session('toast')))) @endif"
    class="pointer-events-none fixed inset-x-0 bottom-24 z-[60] flex flex-col items-center gap-2 px-4 lg:bottom-8 lg:items-end lg:pr-8 print-hidden"
    role="status" aria-live="polite">
    <template x-for="toast in $store.toasts.items" :key="toast.id">
        <div x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
            class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl bg-ink px-4 py-3.5 text-sm text-white shadow-float">
            <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full"
                :class="toast.type === 'error' ? 'bg-danger' : 'bg-accent'">
                <svg x-show="toast.type !== 'error'" viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <svg x-show="toast.type === 'error'" viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M12 7v6M12 17h0"/></svg>
            </span>
            <p class="flex-1 leading-snug" x-text="toast.message"></p>
            <button type="button" class="-m-1 rounded-full p-1 text-white/70 hover:text-white" x-on:click="$store.toasts.dismiss(toast.id)" aria-label="Fechar notificação">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </template>
</div>
