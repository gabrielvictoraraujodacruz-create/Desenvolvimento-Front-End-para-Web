<x-auth-card title="Bem-vindo de volta" subtitle="Entre para salvar receitas e deixar suas avaliações." page-title="Entrar">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
        @csrf
        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email"
                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
            <x-input-error for="email" />
        </div>
        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="text-sm font-medium">Senha</label>
                <a href="{{ route('password.request') }}" class="text-sm text-brand hover:underline">Esqueci a senha</a>
            </div>
            <x-password-input name="password" />
            <x-input-error for="password" />
        </div>
        <label class="flex items-center gap-3 text-sm">
            <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-brand" @checked(old('remember'))>
            Manter conectado
        </label>
        <button type="submit" class="btn btn-primary w-full">Entrar</button>
    </form>

    <p class="mt-8 text-center text-[15px] text-muted">
        Ainda não tem conta? <a href="{{ route('register') }}" class="link">Crie gratuitamente</a>
    </p>
</x-auth-card>
