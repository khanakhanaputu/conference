<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends CrudController
{
    protected string $model = User::class;

    protected string $route = 'users';

    protected string $title = 'Pengguna Admin';

    protected string $singular = 'Pengguna';

    protected array $searchable = ['name', 'email'];

    protected function query(): Builder
    {
        return User::query()->orderBy('name');
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Nama', 'key' => 'name'],
            ['label' => 'Email', 'key' => 'email', 'type' => 'muted'],
            ['label' => 'Dibuat', 'value' => fn ($u) => $u->created_at?->format('j M Y'), 'type' => 'muted'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        $editing = (bool) $item?->exists;

        return [
            'name' => ['label' => 'Nama', 'type' => 'text', 'required' => true],
            'email' => ['label' => 'Email (untuk login)', 'type' => 'email', 'required' => true],
            'password' => [
                'label' => 'Password',
                'type' => 'password',
                'required' => ! $editing,
                'width' => 'full',
                'help' => $editing ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.',
            ],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($item?->getKey())],
            'password' => [$item?->exists ? 'nullable' : 'required', Password::min(8)],
        ];
    }

    protected function prepare(array $data, ?Model $item): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    protected function canDelete(Model $item): bool
    {
        return $item->getKey() !== Auth::id() && User::count() > 1;
    }
}
