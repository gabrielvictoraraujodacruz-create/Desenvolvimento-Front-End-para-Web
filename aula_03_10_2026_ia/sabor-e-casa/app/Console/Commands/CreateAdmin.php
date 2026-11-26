<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin
        {--name= : Nome do administrador}
        {--email= : E-mail de acesso}
        {--password= : Senha (evite em produção: fica no histórico do shell)}';

    protected $description = 'Cria um administrador ou promove um usuário existente a administrador';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->option('email') ?: text('E-mail', required: true)));
        $existing = User::where('email', $email)->first();

        if ($existing) {
            $existing->forceFill(['role' => Role::Admin])->save();
            $this->components->info("{$existing->name} ({$email}) agora é administrador.");

            return self::SUCCESS;
        }

        $name = $this->option('name') ?: text('Nome', default: 'Administrador', required: true);
        $plain = $this->option('password') ?: password('Senha (mín. 8 caracteres, letras e números)', required: true);

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $plain],
            ['name' => ['required', 'max:120'], 'email' => ['required', 'email', 'max:255'], 'password' => ['required', Password::min(8)->letters()->numbers()]],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $plain,
            'email_verified_at' => now(),
            'role' => Role::Admin,
        ])->save();
        $user->profile()->create();

        $this->components->info("Administrador {$email} criado com sucesso.");

        return self::SUCCESS;
    }
}
