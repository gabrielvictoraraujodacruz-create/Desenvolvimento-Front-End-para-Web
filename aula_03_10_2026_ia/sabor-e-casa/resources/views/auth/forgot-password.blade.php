<x-auth-card title="Recuperar senha" subtitle="Informe seu e-mail e enviaremos um link para você criar uma nova senha." page-title="Recuperar senha">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" novalidate>
        @csrf
        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email"
                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
            <x-input-error for="email" />
        </div>
        <button type="submit" class="btn btn-primary w-full">Enviar link de recuperação</button>
    </form>

    <p class="mt-8 text-center text-[15px] text-muted">
        Lembrou? <a href="{{ route('login') }}" class="link">Voltar para o login</a>
    </p>
</x-auth-card>
