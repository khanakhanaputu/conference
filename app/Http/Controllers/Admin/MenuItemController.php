<?php

namespace App\Http\Controllers\Admin;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class MenuItemController extends CrudController
{
    protected string $model = MenuItem::class;

    protected string $route = 'menu-items';

    protected string $title = 'Menu Navigasi';

    protected string $singular = 'Menu';

    protected int $perPage = 100;

    protected function query(): Builder
    {
        // Item level atas berurutan sesuai sort_order, submenu tepat di bawah induknya.
        return MenuItem::query()->with('parent')->orderByRaw(
            'COALESCE((SELECT p.sort_order FROM menu_items p WHERE p.id = menu_items.parent_id), menu_items.sort_order),
             COALESCE(menu_items.parent_id, menu_items.id),
             (menu_items.parent_id IS NOT NULL),
             menu_items.sort_order'
        );
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Label', 'value' => fn ($m) => ($m->parent_id ? '↳ ' : '').$m->label],
            ['label' => 'Tautan', 'key' => 'url', 'type' => 'mono'],
            ['label' => 'Induk', 'value' => fn ($m) => $m->parent?->label ?? '—', 'type' => 'muted'],
            ['label' => 'Urutan', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        $parents = MenuItem::query()
            ->whereNull('parent_id')
            ->when($item?->exists, fn ($q) => $q->whereKeyNot($item->getKey()))
            ->orderBy('sort_order')
            ->pluck('label', 'id')
            ->all();

        return [
            'label' => ['label' => 'Label Menu', 'type' => 'text', 'required' => true],
            'url' => ['label' => 'Tautan', 'type' => 'text', 'required' => true, 'help' => 'Halaman internal: /about. Situs lain: https://... . Untuk induk dropdown tanpa tautan isi #.'],
            'parent_id' => ['label' => 'Induk (submenu dari)', 'type' => 'select', 'options' => $parents, 'placeholder' => '— Menu utama —'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0, 'help' => 'Angka kecil tampil lebih dulu.'],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
            'new_tab' => ['label' => 'Buka di tab baru', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => [
                'nullable', 'integer',
                Rule::exists('menu_items', 'id')->whereNull('parent_id'),
                function (string $attribute, mixed $value, \Closure $fail) use ($item) {
                    if ($value && $item?->exists && ($item->getKey() == $value || $item->children()->exists())) {
                        $fail('Menu ini sudah punya submenu atau menunjuk dirinya sendiri, sehingga tidak bisa dijadikan submenu.');
                    }
                },
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
