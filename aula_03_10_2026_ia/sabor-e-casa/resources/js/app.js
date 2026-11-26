/**
 * Sabor & Casa — comportamento do front-end.
 *
 * O Alpine.js é fornecido pelo Livewire (já incluso no bundle dele), então
 * aqui apenas registramos stores e componentes no evento `alpine:init`.
 */

const parseQuantity = (raw) => {
    const value = String(raw ?? '').trim().replace(',', '.');
    if (value === '') return null;

    // "1 1/2"
    let match = value.match(/^(\d+)\s+(\d+)\/(\d+)$/);
    if (match) return Number(match[1]) + Number(match[2]) / Number(match[3]);

    // "1/2"
    match = value.match(/^(\d+)\/(\d+)$/);
    if (match) return Number(match[1]) / Number(match[2]);

    // "200" ou "1.5"
    if (/^\d+(\.\d+)?$/.test(value)) return Number(value);

    return null;
};

const FRACTIONS = [
    [0.25, '¼'],
    [0.33, '⅓'],
    [0.5, '½'],
    [0.66, '⅔'],
    [0.75, '¾'],
];

const formatQuantity = (number) => {
    if (number >= 10) return String(Math.round(number));

    const whole = Math.floor(number);
    const rest = number - whole;

    for (const [value, glyph] of FRACTIONS) {
        if (Math.abs(rest - value) < 0.04) return whole > 0 ? `${whole} ${glyph}` : glyph;
    }

    if (rest < 0.04) return String(whole);

    return String(Math.round(number * 10) / 10).replace('.', ',');
};

document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    /* Notificações discretas (toasts) */
    Alpine.store('toasts', {
        items: [],
        push(message, type = 'success') {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => this.dismiss(id), 3800);
        },
        dismiss(id) {
            this.items = this.items.filter((item) => item.id !== id);
        },
    });

    window.addEventListener('toast', (event) => {
        const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
        Alpine.store('toasts').push(detail?.message ?? '', detail?.type ?? 'success');
    });

    /* Compartilhar: Web Share API com fallback para copiar link */
    Alpine.data('shareButton', (url, title, text = '') => ({
        copied: false,
        async share() {
            if (navigator.share) {
                try {
                    await navigator.share({ url, title, text });
                    return;
                } catch (error) {
                    if (error?.name === 'AbortError') return;
                }
            }
            await this.copy();
        },
        async copy() {
            try {
                await navigator.clipboard.writeText(url);
            } catch {
                const field = document.createElement('textarea');
                field.value = url;
                field.setAttribute('readonly', '');
                field.style.position = 'absolute';
                field.style.left = '-9999px';
                document.body.appendChild(field);
                field.select();
                document.execCommand('copy');
                field.remove();
            }
            this.copied = true;
            Alpine.store('toasts').push('Link copiado para a área de transferência.');
            setTimeout(() => (this.copied = false), 2500);
        },
    }));

    Alpine.data('servingsScaler', servingsScaler);
    Alpine.data('checklist', checklist);
    Alpine.data('ingredientList', (base, key) => ({ ...servingsScaler(base), ...checklist(key) }));
});

/* Ajuste de porções: recalcula as quantidades numéricas dos ingredientes */
function servingsScaler(base) {
    return {
        base: Number(base) || 1,
        servings: Number(base) || 1,
        increment() {
            if (this.servings < 99) this.servings++;
        },
        decrement() {
            if (this.servings > 1) this.servings--;
        },
        scaled(raw) {
            const quantity = parseQuantity(raw);
            if (quantity === null || this.servings === this.base) return raw;
            return formatQuantity((quantity * this.servings) / this.base);
        },
    };
}

/* Checklist de ingredientes / etapas, lembrado por receita neste navegador */
function checklist(key) {
    return {
        checked: [],
        init() {
            try {
                this.checked = JSON.parse(localStorage.getItem(`checklist:${key}`) ?? '[]');
            } catch {
                this.checked = [];
            }
        },
        toggle(id) {
            this.checked = this.checked.includes(id)
                ? this.checked.filter((item) => item !== id)
                : [...this.checked, id];
            try {
                localStorage.setItem(`checklist:${key}`, JSON.stringify(this.checked));
            } catch {
                /* armazenamento indisponível: segue apenas em memória */
            }
        },
        isChecked(id) {
            return this.checked.includes(id);
        },
        reset() {
            this.checked = [];
            try {
                localStorage.removeItem(`checklist:${key}`);
            } catch {
                /* ignora */
            }
        },
    };
}
