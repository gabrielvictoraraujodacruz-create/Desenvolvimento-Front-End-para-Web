<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('profile');

        return view('pages.profile', [
            'user' => $user,
            'favoritesCount' => $user->favorites()->count(),
            'ratingsCount' => $user->ratings()->count(),
        ]);
    }

    public function update(ProfileUpdateRequest $request, ImageService $images): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $profile = $user->profile;
        $profile->user()->associate($user);
        $profile->fill(['bio' => $data['bio'] ?? null, 'city' => $data['city'] ?? null]);

        $oldAvatar = $profile->avatar;

        if ($request->hasFile('avatar')) {
            $profile->avatar = $images->store($request->file('avatar'), 'avatars');
        } elseif ($request->boolean('remove_avatar')) {
            $profile->avatar = null;
        }

        $profile->save();

        if ($oldAvatar && $oldAvatar !== $profile->avatar) {
            $images->delete($oldAvatar);
        }

        return to_route('profile.edit')->with('toast', 'Perfil atualizado.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $data['password']]);

        // Encerra sessões em outros dispositivos após a troca de senha.
        Auth::logoutOtherDevices($data['password']);

        return to_route('profile.edit')->with('toast', 'Senha alterada com sucesso.');
    }

    public function destroy(Request $request, ImageService $images): RedirectResponse
    {
        $request->validateWithBag('deletion', [
            'delete_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        abort_if($user->isAdmin(), 403, 'Administradores não podem excluir a própria conta por aqui.');

        $avatar = $user->profile?->avatar;

        Auth::logout();
        $user->delete();
        $images->delete($avatar);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('toast', 'Sua conta foi excluída.');
    }
}
