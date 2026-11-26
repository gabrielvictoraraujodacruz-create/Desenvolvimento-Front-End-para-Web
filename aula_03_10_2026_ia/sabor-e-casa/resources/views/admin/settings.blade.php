<x-admin.layout title="Configurações" heading="Configurações" description="Marca, textos do site e destaques. As alterações valem na hora, sem novo deploy.">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <section class="card p-6 sm:p-8" aria-labelledby="marca-title">
            <h2 id="marca-title" class="font-serif text-2xl">Marca</h2>
            <p class="mt-1 text-sm text-muted">O nome aparece no logo, nos títulos das páginas e nos compartilhamentos. As cores ficam centralizadas em <code class="rounded bg-surface px-1.5 py-0.5 text-[13px]">resources/css/app.css</code>.</p>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <x-admin.field name="site_name" label="Nome do site" :value="$values['site_name']" maxlength="60" required />
                <x-admin.field name="contact_email" label="E-mail de contato" type="email" :value="$values['contact_email']" required hint="Recebe as mensagens do formulário de contato." />
                <x-admin.field name="tagline" label="Slogan" :value="$values['tagline']" maxlength="160" required class="md:col-span-2" />
                <x-admin.field name="description" label="Descrição (SEO e rodapé)" type="textarea" rows="3" :value="$values['description']" maxlength="300" required class="md:col-span-2" hint="Usada como meta description padrão. Ideal: até 160 caracteres." />
            </div>
        </section>

        <section class="card p-6 sm:p-8" aria-labelledby="home-title">
            <h2 id="home-title" class="font-serif text-2xl">Página inicial</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <x-admin.field name="hero_title" label="Título do destaque" :value="$values['hero_title']" maxlength="120" required class="md:col-span-2" />
                <x-admin.field name="hero_subtitle" label="Subtítulo do destaque" type="textarea" rows="2" :value="$values['hero_subtitle']" maxlength="240" required class="md:col-span-2" />
                <div class="md:col-span-2">
                    <label for="recipe_of_week_id" class="label">Receita da semana</label>
                    <select id="recipe_of_week_id" name="recipe_of_week_id" class="input" @error('recipe_of_week_id') aria-invalid="true" @enderror>
                        <option value="">Automática (melhor avaliada)</option>
                        @foreach ($recipes as $recipe)
                            <option value="{{ $recipe->id }}" @selected((string) old('recipe_of_week_id', $values['recipe_of_week_id']) === (string) $recipe->id)>{{ $recipe->title }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="recipe_of_week_id" />
                </div>
            </div>
        </section>

        <section class="card p-6 sm:p-8" aria-labelledby="sobre-title">
            <h2 id="sobre-title" class="font-serif text-2xl">Página Sobre</h2>
            <div class="mt-8">
                <x-admin.field name="about_text" label="Texto" type="textarea" rows="8" :value="$values['about_text']" maxlength="5000" hint="Separe parágrafos com uma linha em branco. Deixe vazio para usar o texto padrão." />
            </div>
        </section>

        <section class="card p-6 sm:p-8" aria-labelledby="redes-title">
            <h2 id="redes-title" class="font-serif text-2xl">Redes sociais</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <x-admin.field name="instagram_url" label="Instagram (URL)" type="url" :value="$values['instagram_url']" placeholder="https://instagram.com/..." />
                <x-admin.field name="youtube_url" label="YouTube (URL)" type="url" :value="$values['youtube_url']" placeholder="https://youtube.com/@..." />
                <x-admin.field name="pinterest_url" label="Pinterest (URL)" type="url" :value="$values['pinterest_url']" placeholder="https://pinterest.com/..." />
                <x-admin.field name="twitter_handle" label="Usuário no X/Twitter" :value="$values['twitter_handle']" placeholder="@saborecasa" hint="Usado nos Twitter/X Cards." />
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary">Salvar configurações</button>
        </div>
    </form>
</x-admin.layout>
