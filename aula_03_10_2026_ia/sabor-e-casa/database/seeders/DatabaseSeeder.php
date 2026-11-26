<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use App\Support\CatalogCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAdmin();

        $this->call([
            CategorySeeder::class,
            RecipeSeeder::class,
        ]);

        // Leitores e avaliações fictícias só fora de produção.
        if (! app()->isProduction()) {
            $this->call(DemoActivitySeeder::class);
        }

        CatalogCache::flush();
    }

    /**
     * Administrador inicial a partir do .env (ADMIN_EMAIL / ADMIN_PASSWORD).
     * Nenhuma senha fica no código: sem ADMIN_PASSWORD, uma senha aleatória é
     * gerada e exibida uma única vez no terminal.
     */
    private function createAdmin(): void
    {
        $email = config('admin.email');

        if (blank($email)) {
            $this->command?->warn('ADMIN_EMAIL não definido: nenhum administrador criado. Use "php artisan app:create-admin".');

            return;
        }

        $password = config('admin.password');
        $generated = blank($password);
        $password = $generated ? Str::password(16) : $password;

        $admin = User::firstOrNew(['email' => mb_strtolower($email)]);

        if (! $admin->exists) {
            $admin->forceFill([
                'name' => config('admin.name'),
                'password' => $password,
                'email_verified_at' => now(),
                'role' => Role::Admin,
            ])->save();
            $admin->profile()->create();

            $this->command?->info("Administrador criado: {$admin->email}".($generated ? " | senha gerada: {$password}" : ''));

            return;
        }

        if (! $admin->isAdmin()) {
            $admin->forceFill(['role' => Role::Admin])->save();
        }

        $this->command?->info("Administrador já existente: {$admin->email}");
    }
}
