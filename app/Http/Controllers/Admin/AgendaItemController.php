<?php

namespace App\Http\Controllers\Admin;

use App\Models\AgendaItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AgendaItemController extends CrudController
{
    protected string $model = AgendaItem::class;

    protected string $route = 'agenda-items';

    protected string $title = 'Agenda Acara';

    protected string $singular = 'Agenda';

    protected array $searchable = ['title', 'location'];

    protected function query(): Builder
    {
        return AgendaItem::query()->chronological();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Hari', 'value' => fn ($a) => $a->day->format('D, j M Y'), 'type' => 'mono'],
            ['label' => 'Waktu', 'value' => fn ($a) => $a->time_label, 'type' => 'mono'],
            ['label' => 'Kegiatan', 'key' => 'title'],
            ['label' => 'Tempat', 'key' => 'location', 'type' => 'muted'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'title' => ['label' => 'Nama Kegiatan', 'type' => 'text', 'required' => true, 'width' => 'full'],
            'day' => ['label' => 'Tanggal', 'type' => 'date', 'required' => true],
            'location' => ['label' => 'Ruangan / Tempat', 'type' => 'text'],
            'start_time' => ['label' => 'Jam Mulai', 'type' => 'time', 'required' => true],
            'end_time' => ['label' => 'Jam Selesai', 'type' => 'time'],
            'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'width' => 'full'],
            'sort_order' => ['label' => 'Urutan (jika jam sama)', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'day' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
