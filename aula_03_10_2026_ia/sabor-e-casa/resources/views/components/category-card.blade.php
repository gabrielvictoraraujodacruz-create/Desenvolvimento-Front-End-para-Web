@props(['category', 'count' => null, 'size' => 'md'])

<a href="{{ $category->url() }}" {{ $attributes->merge(['class' => 'group relative block overflow-hidden rounded-2xl bg-surface']) }}>
    <div @class(['relative overflow-hidden', 'aspect-[4/5]' => $size === 'lg', 'aspect-square' => $size !== 'lg'])>
        @if ($category->hasImage())
            <img src="{{ $category->imageUrl('sm') }}" srcset="{{ $category->imageUrl('sm') }} 480w, {{ $category->imageUrl() }} 1000w"
                sizes="(min-width: 1024px) 20vw, 50vw" alt="" width="480" height="480" loading="lazy" decoding="async"
                class="size-full object-cover transition duration-700 ease-out group-hover:scale-105">
            <div class="absolute inset-0 bg-linear-to-t from-ink/70 via-ink/10 to-transparent"></div>
        @else
            <div class="flex size-full items-center justify-center bg-brand-soft">
                <span class="font-serif text-6xl italic text-brand/25 transition duration-500 group-hover:scale-110">{{ mb_substr($category->name, 0, 1) }}</span>
            </div>
        @endif
    </div>
    <div @class([
        'absolute inset-x-0 bottom-0 p-4 sm:p-5',
        'text-white' => $category->hasImage(),
        'text-ink' => ! $category->hasImage(),
    ])>
        <h3 @class(['font-serif text-lg leading-tight sm:text-xl', 'text-white' => $category->hasImage()])>{{ $category->name }}</h3>
        @if ($count !== null)
            <p @class(['mt-1 text-[12px] font-medium uppercase tracking-[0.1em]', 'text-white/80' => $category->hasImage(), 'text-muted' => ! $category->hasImage()])>
                {{ $count }} {{ $count === 1 ? 'receita' : 'receitas' }}
            </p>
        @endif
    </div>
</a>
