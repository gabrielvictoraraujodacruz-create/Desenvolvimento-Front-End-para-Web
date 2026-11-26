<x-layout title="Contato" description="Fale com a equipe do {{ setting('site_name') }}: sugestões de receitas, dúvidas e parcerias." :canonical="route('contact')">
    <div class="container-page grid gap-12 py-10 sm:py-16 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5">
            <x-breadcrumb :items="[['label' => 'Contato']]" />
            <h1 class="mt-8 font-serif text-4xl leading-tight sm:text-5xl">Vamos conversar</h1>
            <p class="mt-5 text-[17px] leading-relaxed text-muted">Tem uma sugestão de receita, encontrou um erro ou quer propor uma parceria? Escreva para a gente — lemos tudo com atenção.</p>

            <div class="mt-10 space-y-5 border-t border-line pt-8">
                <div class="flex items-start gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-surface text-brand"><x-icon name="mail" /></span>
                    <div>
                        <p class="text-sm font-semibold">E-mail</p>
                        <a href="mailto:{{ setting('contact_email') }}" class="text-[15px] text-muted transition hover:text-brand">{{ setting('contact_email') }}</a>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-surface text-brand"><x-icon name="clock" /></span>
                    <div>
                        <p class="text-sm font-semibold">Tempo de resposta</p>
                        <p class="text-[15px] text-muted">Em até 2 dias úteis.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card p-6 sm:p-10">
                @if (session('status'))
                    <div class="mb-8 flex items-start gap-3 rounded-2xl bg-success-soft px-5 py-4 text-sm text-success" role="status">
                        <x-icon name="check" class="mt-0.5 size-5" />
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6" novalidate>
                    @csrf
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Nome</label>
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120" autocomplete="name"
                                class="input" @error('name') aria-invalid="true" aria-describedby="name-erro" @enderror>
                            <x-input-error for="name" />
                        </div>
                        <div>
                            <label for="email" class="label">E-mail</label>
                            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required autocomplete="email"
                                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
                            <x-input-error for="email" />
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="label">Assunto</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="160"
                            class="input" @error('subject') aria-invalid="true" aria-describedby="subject-erro" @enderror>
                        <x-input-error for="subject" />
                    </div>
                    <div>
                        <label for="message" class="label">Mensagem</label>
                        <textarea id="message" name="message" rows="6" required maxlength="5000"
                            class="input resize-y" @error('message') aria-invalid="true" aria-describedby="message-erro" @enderror>{{ old('message') }}</textarea>
                        <x-input-error for="message" />
                    </div>
                    {{-- honeypot anti-spam --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Não preencha este campo</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Enviar mensagem</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
