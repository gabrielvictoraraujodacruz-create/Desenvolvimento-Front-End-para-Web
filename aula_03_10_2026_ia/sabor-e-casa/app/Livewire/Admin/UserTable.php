<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserTable extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', User::class);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'role'], true)) {
            $this->resetPage();
        }
    }

    public function changeRole(int $id, string $role): void
    {
        $target = User::findOrFail($id);
        Gate::authorize('changeRole', $target);

        $newRole = Role::tryFrom($role);

        if (! $newRole) {
            return;
        }

        // role não é fillable: atribuição explícita e auditável.
        $target->role = $newRole;
        $target->save();

        $this->dispatch('toast', message: "{$target->name} agora é {$newRole->label()}.");
    }

    public function delete(int $id, ImageService $images): void
    {
        $target = User::with('profile')->findOrFail($id);
        Gate::authorize('delete', $target);

        $avatar = $target->profile?->avatar;
        $target->delete();
        $images->delete($avatar);

        $this->dispatch('toast', message: 'Usuário excluído.');
    }

    public function paginationView(): string
    {
        return 'vendor.pagination.livewire';
    }

    public function render(): View
    {
        $term = trim($this->search);

        return view('livewire.admin.user-table', [
            'users' => User::query()
                ->with('profile:id,user_id,avatar')
                ->withCount(['favorites', 'ratings'])
                ->when($term !== '', fn ($q) => $q->where(function ($q) use ($term) {
                    $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                    $q->where('name', 'like', $like)->orWhere('email', 'like', $like);
                }))
                ->when(Role::tryFrom($this->role), fn ($q, $role) => $q->where('role', $role->value))
                ->latest()
                ->paginate(20),
            'roles' => Role::cases(),
        ]);
    }
}
