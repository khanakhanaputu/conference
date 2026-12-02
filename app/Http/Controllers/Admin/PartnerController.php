<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PartnerController extends CrudController
{
    protected string $model = Partner::class;

    protected string $route = 'partners';

    protected string $title = 'Sponsor & Mitra';

    protected string $singular = 'Mitra';

    protected string $uploadDir = 'partners';

    protected array $searchable = ['name'];

    protected function query(): Builder
    {
        return Partner::query()->ordered();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Logo', 'key' => 'logo', 'type' => 'image'],
            ['label' => 'Nama', 'key' => 'name'],
            ['label' => 'Kategori', 'key' => 'type', 'type' => 'badge', 'options' => Partner::TYPES],
            ['label' => 'Website', 'key' => 'url', 'type' => 'muted'],
            ['label' => 'Urutan', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'name' => ['label' => 'Nama Institusi', 'type' => 'text', 'required' => true],
            'type' => ['label' => 'Kategori', 'type' => 'select', 'options' => Partner::TYPES, 'default' => 'supporter', 'required' => true, 'help' => '"Organized By" dan "Supported By" tampil di footer; sponsor & mitra tampil di beranda.'],
            'logo' => ['label' => 'Logo', 'type' => 'image', 'help' => 'PNG transparan (maks. 3 MB). Jika kosong, nama institusi ditampilkan sebagai teks.'],
            'url' => ['label' => 'Website', 'type' => 'url'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(Partner::TYPES))],
            'logo' => ['nullable', 'image', 'max:3072'],
            'url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
