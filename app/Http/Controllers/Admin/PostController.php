<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PostController extends CrudController
{
    protected string $model = Post::class;

    protected string $route = 'posts';

    protected string $title = 'Berita & Pengumuman';

    protected string $singular = 'Berita';

    protected string $uploadDir = 'posts';

    protected array $searchable = ['title', 'excerpt'];

    protected function query(): Builder
    {
        return Post::query()->orderByDesc('published_at')->orderByDesc('id');
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
            ['label' => 'Judul', 'key' => 'title'],
            ['label' => 'Tanggal Terbit', 'value' => fn ($p) => $p->published_at?->format('j M Y H:i') ?? '—', 'type' => 'muted'],
            ['label' => 'Terbit', 'key' => 'is_published', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'title' => ['label' => 'Judul', 'type' => 'text', 'required' => true, 'width' => 'full'],
            'slug' => ['label' => 'Slug (URL)', 'type' => 'text', 'help' => 'Kosongkan untuk dibuat otomatis dari judul.'],
            'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'datetime', 'help' => 'Kosongkan untuk memakai waktu sekarang. Tanggal di masa depan = terbit terjadwal.'],
            'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'width' => 'full', 'help' => 'Tampil di daftar berita. Maks. 400 karakter.'],
            'content' => ['label' => 'Isi Berita', 'type' => 'editor', 'width' => 'full'],
            'image' => ['label' => 'Gambar Utama', 'type' => 'image'],
            'is_published' => ['label' => 'Terbitkan', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:150',
                Rule::unique('posts', 'slug')->ignore($item?->getKey()),
            ],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ];
    }

    protected function prepare(array $data, ?Model $item): array
    {
        if (empty($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $item);
        }

        if (empty($data['published_at'])) {
            $data['published_at'] = $item?->published_at ?? now();
        }

        return $data;
    }
}
