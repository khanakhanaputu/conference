<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PageController extends CrudController
{
    protected string $model = Page::class;

    protected string $route = 'pages';

    protected string $title = 'Halaman';

    protected string $singular = 'Halaman';

    protected string $uploadDir = 'pages';

    protected array $searchable = ['title', 'slug'];

    protected function query(): Builder
    {
        return Page::query()->orderByDesc('is_system')->orderBy('title');
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Judul', 'key' => 'title'],
            ['label' => 'URL', 'value' => fn ($p) => '/'.$p->slug, 'type' => 'mono'],
            ['label' => 'Jenis', 'value' => fn ($p) => $p->is_system ? 'Halaman sistem' : 'Halaman kustom', 'type' => 'muted'],
            ['label' => 'Terbit', 'key' => 'is_published', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'title' => ['label' => 'Judul Halaman', 'type' => 'text', 'required' => true],
            'slug' => [
                'label' => 'Slug (URL)',
                'type' => 'text',
                'disabled' => (bool) $item?->is_system,
                'help' => $item?->is_system
                    ? 'Halaman sistem: URL tidak dapat diubah.'
                    : 'Kosongkan untuk dibuat otomatis dari judul. Contoh: "about" menjadi /about.',
            ],
            'subtitle' => ['label' => 'Sub-judul (di banner)', 'type' => 'text', 'width' => 'full'],
            'content' => [
                'label' => 'Isi Halaman',
                'type' => 'editor',
                'width' => 'full',
                'help' => $item?->is_system
                    ? 'Teks pengantar yang tampil di atas bagian data (pembicara, agenda, dst. dikelola di menu masing-masing).'
                    : null,
            ],
            'image' => ['label' => 'Gambar Banner', 'type' => 'image', 'help' => 'Opsional. Latar banner judul halaman.'],
            'meta_description' => ['label' => 'Deskripsi SEO', 'type' => 'textarea', 'help' => 'Maks. 300 karakter.'],
            'is_published' => ['label' => 'Terbitkan halaman ini', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];

        if (! $item?->is_system) {
            $rules['slug'] = [
                'nullable', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:100',
                Rule::unique('pages', 'slug')->ignore($item?->getKey()),
                Rule::notIn(Page::RESERVED_SLUGS),
            ];
        }

        return $rules;
    }

    protected function prepare(array $data, ?Model $item): array
    {
        if ($item?->is_system) {
            unset($data['slug']);
        } elseif (empty($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $item);
        }

        return $data;
    }

    protected function canDelete(Model $item): bool
    {
        return ! $item->is_system;
    }
}
