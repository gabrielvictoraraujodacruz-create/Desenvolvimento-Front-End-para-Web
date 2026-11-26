<x-auth-card title="Criar nova senha" subtitle="Escolha uma senha nova para a sua conta." page-title="Redefinir senha">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username"
                class="input" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
            <x-input-error for="email" />
        </div>
        <div>
            <label for="password" class="label">Nova senha</label>
            <x-password-input name="password" autocomplete="new-password" autofocus />
            <x-input-error for="password" />
        </div>
        <div>
            <label for="password_confirmation" class="label">Confirme a nova senha</label>
            <x-password-input name="password_confirmation" autocomplete="new-password" />
        </div>
        <button type="submit" class="btn btn-primary w-full">Salvar nova senha</button>
    </form>
</x-auth-card>
