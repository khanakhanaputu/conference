<?php

namespace App\Http\Controllers\Admin;

use App\Models\Speaker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class SpeakerController extends CrudController
{
    protected string $model = Speaker::class;

    protected string $route = 'speakers';

    protected string $title = 'Pembicara';

    protected string $singular = 'Pembicara';

    protected string $uploadDir = 'speakers';

    protected array $searchable = ['name', 'title', 'affiliation'];

    protected function query(): Builder
    {
        return Speaker::query()->ordered();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Foto', 'key' => 'photo', 'type' => 'image'],
            ['label' => 'Nama', 'key' => 'name'],
            ['label' => 'Jabatan / Afiliasi', 'value' => fn ($s) => collect([$s->title, $s->affiliation])->filter()->implode(' — '), 'type' => 'muted'],
            ['label' => 'Jenis', 'key' => 'type', 'type' => 'badge', 'options' => Speaker::TYPES],
            ['label' => 'Urutan', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'name' => ['label' => 'Nama (beserta gelar)', 'type' => 'text', 'required' => true],
            'type' => ['label' => 'Jenis Pembicara', 'type' => 'select', 'options' => Speaker::TYPES, 'default' => 'keynote', 'required' => true],
            'title' => ['label' => 'Jabatan / Bidang', 'type' => 'text', 'help' => 'Contoh: Professor of Computer Science'],
            'affiliation' => ['label' => 'Institusi & Negara', 'type' => 'text', 'help' => 'Contoh: University of Example, Indonesia'],
            'photo' => ['label' => 'Foto', 'type' => 'image', 'help' => 'Rasio 1:1 atau 4:5, min. 400 px.'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0],
            'bio' => ['label' => 'Biografi Singkat', 'type' => 'textarea', 'width' => 'full'],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(Speaker::TYPES))],
            'title' => ['nullable', 'string', 'max:200'],
            'affiliation' => ['nullable', 'string', 'max:200'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'bio' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
