<div x-data="{ confirmId: null, confirmName: '' }">
    <div class="card flex flex-col gap-3 p-4 sm:flex-row">
        <div class="relative flex-1">
            <label for="user-busca" class="sr-only">Buscar por nome ou e-mail</label>
            <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
            <input id="user-busca" type="search" wire:model.live.debounce.400ms="search" placeholder="Buscar por nome ou e-mail…" class="input h-11 rounded-full pl-10">
        </div>
        <div class="relative">
            <label for="user-role" class="sr-only">Perfil</label>
            <select id="user-role" wire:model.live="role" class="input h-11 appearance-none rounded-full pr-10 sm:w-52">
                <option value="">Todos os perfis</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->value }}">{{ $r->label() }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
        </div>
    </div>

    <div class="mt-6" wire:loading.class="opacity-60" wire:target="search,role,gotoPage,nextPage,previousPage">
        @if ($users->isEmpty())
            <div class="card"><x-empty-state icon="users" title="Nenhum usuário encontrado" /></div>
        @else
            <div class="card overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <caption class="sr-only">Usuários cadastrados</caption>
                    <thead class="border-b border-line bg-surface/60 text-[11px] uppercase tracking-[0.1em] text-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Usuário</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Perfil</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Atividade</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Cadastro</th>
                            <th scope="col" class="px-5 py-3"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($users as $user)
                            @php($self = $user->is(auth()->user()))
                            <tr wire:key="user-{{ $user->id }}">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :user="$user" class="size-10" />
                                        <div class="min-w-0">
                                            <p class="truncate font-medium">{{ $user->name }} @if ($self)<span class="text-xs text-muted">(você)</span>@endif</p>
                                            <p class="truncate text-[13px] text-muted">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    @if ($self)
                                        <span class="badge">{{ $user->role->label() }}</span>
                                    @else
                                        <label for="role-{{ $user->id }}" class="sr-only">Perfil de {{ $user->name }}</label>
                                        <select id="role-{{ $user->id }}" class="input h-9 w-40 py-1 text-sm"
                                            x-on:change="$wire.changeRole({{ $user->id }}, $event.target.value)">
                                            @foreach ($roles as $r)
                                                <option value="{{ $r->value }}" @selected($user->role === $r)>{{ $r->label() }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-[13px] text-muted">{{ $user->favorites_count }} favoritos · {{ $user->ratings_count }} avaliações</td>
                                <td class="px-3 py-3 text-[13px] text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 text-right">
                                    @unless ($self)
                                        <button type="button" x-on:click="confirmId = {{ $user->id }}; confirmName = @js($user->name)" class="icon-btn size-9 text-danger hover:bg-danger-soft" aria-label="Excluir {{ $user->name }}"><x-icon name="trash" class="size-4" /></button>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-8">{{ $users->links() }}</div>
        @endif
    </div>

    <div x-cloak x-show="confirmId" class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" role="alertdialog" aria-modal="true" aria-labelledby="user-excluir-titulo">
        <div x-show="confirmId" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="confirmId = null"></div>
        <div x-show="confirmId" x-transition x-trap.noscroll="confirmId" class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-float sm:p-8">
            <h2 id="user-excluir-titulo" class="font-serif text-2xl">Excluir <span x-text="confirmName"></span>?</h2>
            <p class="mt-2 text-[15px] text-muted">A conta, os favoritos e as avaliações deste usuário serão removidos definitivamente.</p>
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" class="btn btn-ghost" x-on:click="confirmId = null">Cancelar</button>
                <button type="button" class="btn btn-danger" x-on:click="$wire.delete(confirmId); confirmId = null">Excluir</button>
            </div>
        </div>
    </div>
</div>
