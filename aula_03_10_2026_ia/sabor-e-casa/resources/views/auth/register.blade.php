<x-auth-card title="Crie sua conta" subtitle="Monte seu caderno de receitas favoritas e avalie o que você cozinhou." page-title="Criar conta">
    <form method="POST" action="{{ route('register.store') }}" class="space-y-5" novalidate>
        @csrf
        <div>
            <label for="name" class="label">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="120"
                class="input" @error('name') aria-invalid="true" aria-describedby="name-erro" @enderror>
            <x-input-error for="name" />
        </div>
        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email"
                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
            <x-input-error for="email" />
        </div>
        <div>
            <label for="password" class="label">Senha</label>
            <x-password-input name="password" autocomplete="new-password" aria-describedby="senha-ajuda" />
            <p id="senha-ajuda" class="mt-1.5 text-[13px] text-muted">Mínimo de 8 caracteres, com letras e números.</p>
            <x-input-error for="password" />
        </div>
        <div>
            <label for="password_confirmation" class="label">Confirme a senha</label>
            <x-password-input name="password_confirmation" autocomplete="new-password" />
        </div>
        <div>
            <label class="flex items-start gap-3 text-sm leading-relaxed">
                <input type="checkbox" name="terms" value="1" class="mt-0.5 size-4 rounded accent-brand" @checked(old('terms')) required
                    @error('terms') aria-invalid="true" aria-describedby="terms-erro" @enderror>
                <span>Li e concordo com o uso dos meus dados para criar a conta, conforme a LGPD. Você pode excluir sua conta a qualquer momento.</span>
            </label>
            <x-input-error for="terms" />
        </div>
        <button type="submit" class="btn btn-primary w-full">Criar conta</button>
    </form>

    <p class="mt-8 text-center text-[15px] text-muted">
        Já tem conta? <a href="{{ route('login') }}" class="link">Entrar</a>
    </p>
</x-auth-card>
