<?php

namespace Tests\Feature;

use App\Livewire\NewsletterForm;
use App\Mail\ContactMessageReceived;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_requires_login(): void
    {
        $this->get('/perfil')->assertRedirect(route('login'));
    }

    public function test_user_updates_profile_and_avatar(): void
    {
        Storage::fake('public');
        $user = $this->user();

        $this->actingAs($user)->put('/perfil', [
            'name' => 'Maria <b>Silva</b>',
            'email' => 'maria@example.com',
            'city' => 'Recife',
            'bio' => 'Amo pão.',
            'avatar' => UploadedFile::fake()->image('eu.jpg', 400, 400),
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Maria Silva', $user->name);
        $this->assertSame('Recife', $user->profile->city);
        Storage::disk('public')->assertExists($user->profile->avatar);
    }

    public function test_avatar_validation(): void
    {
        $this->actingAs($this->user())->put('/perfil', [
            'name' => 'Teste',
            'email' => 'teste@example.com',
            'avatar' => UploadedFile::fake()->create('script.svg', 5, 'image/svg+xml'),
        ])->assertSessionHasErrors('avatar');
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'senhaAntiga1']);

        $this->actingAs($user)->put('/perfil/senha', [
            'current_password' => 'errada',
            'password' => 'senhaNova123',
            'password_confirmation' => 'senhaNova123',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($user)->put('/perfil/senha', [
            'current_password' => 'senhaAntiga1',
            'password' => 'senhaNova123',
            'password_confirmation' => 'senhaNova123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('senhaNova123', $user->fresh()->password));
    }

    public function test_user_can_delete_account(): void
    {
        $user = User::factory()->create(['password' => 'senhaSegura1']);

        $this->actingAs($user)->delete('/perfil', ['delete_password' => 'senhaSegura1'])->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertModelMissing($user);
    }

    public function test_contact_form_stores_and_notifies(): void
    {
        Mail::fake();

        $this->post('/contato', [
            'name' => 'João',
            'email' => 'joao@example.com',
            'subject' => 'Sugestão',
            'message' => 'Que tal uma receita de cuscuz paulista?',
        ])->assertRedirect(route('contact'))->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', ['email' => 'joao@example.com']);
        Mail::assertSent(ContactMessageReceived::class);
    }

    public function test_contact_form_validation_and_honeypot(): void
    {
        $this->post('/contato', ['name' => '', 'email' => 'x', 'subject' => '', 'message' => 'oi'])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post('/contato', [
            'name' => 'Robô', 'email' => 'bot@example.com', 'subject' => 'Spam', 'message' => 'Compre agora mesmo!!!', 'website' => 'http://spam',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_newsletter_subscription(): void
    {
        Livewire::test(NewsletterForm::class)
            ->set('email', 'invalido')
            ->call('subscribe')
            ->assertHasErrors('email')
            ->set('email', 'Leitor@Example.com')
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertSet('subscribed', true);

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'leitor@example.com']);
    }
}
