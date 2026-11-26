<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Bem-vindo de volta');
        $this->get('/register')->assertOk()->assertSee('Crie sua conta');
    }

    public function test_user_can_register_as_common_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ana Souza',
            'email' => 'ANA@Example.com',
            'password' => 'senhaSegura123',
            'password_confirmation' => 'senhaSegura123',
            'terms' => '1',
            'role' => 'admin', // tentativa de escalonamento deve ser ignorada
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'ana@example.com')->firstOrFail();
        $this->assertSame(Role::User, $user->role);
        $this->assertDatabaseHas('profiles', ['user_id' => $user->id]);
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'existe@example.com']);

        $this->post('/register', [
            'name' => '',
            'email' => 'existe@example.com',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors(['name', 'email', 'password', 'terms']);

        $this->assertGuest();
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'senhaSegura123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'senhaSegura123'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_is_redirected_to_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'senhaSegura123']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'senhaSegura123'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'errada'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'errada']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'errada'])->assertStatus(429);
    }

    public function test_login_redirect_parameter_only_accepts_internal_urls(): void
    {
        $this->get('/login?redirect=https://site-malicioso.com/x');
        $this->assertNull(session('url.intended'));

        $this->get('/login?redirect='.urlencode(url('/receitas/abc')));
        $this->assertSame(url('/receitas/abc'), session('url.intended'));
    }

    public function test_password_reset_link_can_be_requested(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/esqueci-a-senha', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post('/redefinir-senha', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'novaSenha123',
            'password_confirmation' => 'novaSenha123',
        ])->assertRedirect(route('login'));

        $this->post('/login', ['email' => $user->email, 'password' => 'novaSenha123']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_users_cannot_see_guest_pages(): void
    {
        $this->actingAs($this->user())->get('/login')->assertRedirect(route('home'));
    }
}
