<?php

namespace App\Http\Controllers\Admin;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TopicController extends CrudController
{
    protected string $model = Topic::class;

    protected string $route = 'topics';

    protected string $title = 'Topik / Tema Konferensi';

    protected string $singular = 'Topik';

    protected array $searchable = ['title'];

    protected function query(): Builder
    {
        return Topic::query()->ordered();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Urutan', 'key' => 'sort_order'],
            ['label' => 'Topik', 'key' => 'title'],
            ['label' => 'Keterangan', 'key' => 'description', 'type' => 'muted'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'title' => ['label' => 'Nama Topik', 'type' => 'text', 'required' => true, 'width' => 'full'],
            'description' => ['label' => 'Keterangan Singkat', 'type' => 'textarea', 'width' => 'full'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
