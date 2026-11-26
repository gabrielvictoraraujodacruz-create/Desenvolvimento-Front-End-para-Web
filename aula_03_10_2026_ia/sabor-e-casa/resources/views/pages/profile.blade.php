<x-layout title="Meu perfil" noindex>
    <section class="border-b border-line">
        <div class="container-page flex flex-col gap-6 py-10 sm:flex-row sm:items-center sm:py-14">
            <x-avatar :user="$user" class="size-20 text-2xl" />
            <div>
                <p class="eyebrow">Minha conta</p>
                <h1 class="mt-1 font-serif text-4xl leading-tight">{{ $user->name }}</h1>
                <p class="mt-2 text-[15px] text-muted">
                    Membro desde {{ $user->created_at->translatedFormat('F \d\e Y') }} ·
                    <a href="{{ route('favorites.index') }}" class="hover:text-brand">{{ $favoritesCount }} {{ $favoritesCount === 1 ? 'favorito' : 'favoritos' }}</a> ·
                    {{ $ratingsCount }} {{ $ratingsCount === 1 ? 'avaliação' : 'avaliações' }}
                </p>
            </div>
        </div>
    </section>

    <div class="container-page grid gap-10 py-10 sm:py-14 lg:grid-cols-12">
        <nav aria-label="Seções do perfil" class="lg:col-span-3">
            <ul class="flex gap-2 overflow-x-auto scrollbar-none lg:sticky lg:top-28 lg:flex-col">
                <li><a href="#dados" class="chip whitespace-nowrap lg:w-full lg:rounded-xl lg:border-0 lg:bg-transparent lg:px-3 lg:hover:bg-surface"><x-icon name="user" class="size-4" />Dados pessoais</a></li>
                <li><a href="#senha" class="chip whitespace-nowrap lg:w-full lg:rounded-xl lg:border-0 lg:bg-transparent lg:px-3 lg:hover:bg-surface"><x-icon name="settings" class="size-4" />Senha</a></li>
                @unless ($user->isAdmin())
                    <li><a href="#excluir" class="chip whitespace-nowrap lg:w-full lg:rounded-xl lg:border-0 lg:bg-transparent lg:px-3 lg:hover:bg-surface"><x-icon name="trash" class="size-4" />Excluir conta</a></li>
                @endunless
            </ul>
        </nav>

        <div class="space-y-8 lg:col-span-9">
            {{-- Dados pessoais --}}
            <section id="dados" class="card scroll-mt-28 p-6 sm:p-8" aria-labelledby="dados-title">
                <h2 id="dados-title" class="font-serif text-2xl">Dados pessoais</h2>
                <p class="mt-1 text-sm text-muted">Essas informações aparecem apenas para você.</p>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-8 space-y-6" novalidate
                    x-data="{ preview: null, remove: false }">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-wrap items-center gap-5">
                        <div class="relative size-20 shrink-0">
                            <template x-if="preview"><img :src="preview" alt="Pré-visualização da nova foto" class="size-20 rounded-full object-cover ring-1 ring-line"></template>
                            <div x-show="!preview"><x-avatar :user="$user" class="size-20 text-2xl" /></div>
                        </div>
                        <div>
                            <label for="avatar" class="btn btn-ghost btn-sm cursor-pointer"><x-icon name="upload" class="size-4" />Trocar foto</label>
                            <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                x-on:change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null; remove = false">
                            @if ($user->profile->avatar)
                                <label class="ml-2 inline-flex items-center gap-2 text-sm text-muted">
                                    <input type="checkbox" name="remove_avatar" value="1" x-model="remove" class="size-4 accent-brand"> Remover foto
                                </label>
                            @endif
                            <p class="mt-2 text-[13px] text-muted">JPG, PNG ou WebP, até 2 MB, mínimo 120×120 px.</p>
                            <x-input-error for="avatar" />
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Nome</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="120" autocomplete="name"
                                class="input" @error('name') aria-invalid="true" aria-describedby="name-erro" @enderror>
                            <x-input-error for="name" />
                        </div>
                        <div>
                            <label for="email" class="label">E-mail</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
                            <x-input-error for="email" />
                        </div>
                        <div>
                            <label for="city" class="label">Cidade <span class="font-normal text-muted">(opcional)</span></label>
                            <input id="city" name="city" type="text" value="{{ old('city', $user->profile->city) }}" maxlength="120" autocomplete="address-level2"
                                class="input" @error('city') aria-invalid="true" aria-describedby="city-erro" @enderror>
                            <x-input-error for="city" />
                        </div>
                    </div>
                    <div>
                        <label for="bio" class="label">Sobre você <span class="font-normal text-muted">(opcional)</span></label>
                        <textarea id="bio" name="bio" rows="3" maxlength="500" class="input resize-y"
                            placeholder="Ex.: Apaixonada por pães de fermentação natural." @error('bio') aria-invalid="true" aria-describedby="bio-erro" @enderror>{{ old('bio', $user->profile->bio) }}</textarea>
                        <x-input-error for="bio" />
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                </form>
            </section>

            {{-- Senha --}}
            <section id="senha" class="card scroll-mt-28 p-6 sm:p-8" aria-labelledby="senha-title">
                <h2 id="senha-title" class="font-serif text-2xl">Alterar senha</h2>
                <p class="mt-1 text-sm text-muted">Ao trocar a senha, as sessões em outros dispositivos são encerradas.</p>
                <form method="POST" action="{{ route('profile.password') }}" class="mt-8 grid gap-6 sm:grid-cols-2" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2 sm:max-w-sm">
                        <label for="current_password" class="label">Senha atual</label>
                        <x-password-input name="current_password" bag="password" />
                        <x-input-error for="current_password" bag="password" />
                    </div>
                    <div>
                        <label for="new_password" class="label">Nova senha</label>
                        <x-password-input name="password" id="new_password" autocomplete="new-password" bag="password" />
                        <x-input-error for="password" bag="password" />
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Confirme a nova senha</label>
                        <x-password-input name="password_confirmation" autocomplete="new-password" bag="password" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary">Atualizar senha</button>
                    </div>
                </form>
            </section>

            {{-- Excluir --}}
            @unless ($user->isAdmin())
                <section id="excluir" class="scroll-mt-28 rounded-2xl border border-danger/25 bg-danger-soft/40 p-6 sm:p-8" aria-labelledby="excluir-title"
                    x-data="{ confirm: {{ $errors->deletion->any() ? 'true' : 'false' }} }">
                    <h2 id="excluir-title" class="font-serif text-2xl">Excluir conta</h2>
                    <p class="mt-1 max-w-2xl text-sm text-muted">Seus favoritos, avaliações e dados pessoais serão apagados de forma definitiva.</p>
                    <button type="button" class="btn btn-danger mt-6" x-show="!confirm" x-on:click="confirm = true">Quero excluir minha conta</button>
                    <form method="POST" action="{{ route('profile.destroy') }}" x-show="confirm" x-cloak class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end">
                        @csrf
                        @method('DELETE')
                        <div class="flex-1 sm:max-w-xs">
                            <label for="delete_password" class="label">Confirme com sua senha</label>
                            <x-password-input name="delete_password" bag="deletion" />
                            <x-input-error for="delete_password" bag="deletion" />
                        </div>
                        <div class="flex gap-3">
                            <button type="button" class="btn btn-ghost" x-on:click="confirm = false">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Excluir definitivamente</button>
                        </div>
                    </form>
                </section>
            @endunless
        </div>
    </div>
</x-layout>
