<?php

namespace App\Http\Controllers\Admin;

use App\Models\ImportantDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ImportantDateController extends CrudController
{
    protected string $model = ImportantDate::class;

    protected string $route = 'important-dates';

    protected string $title = 'Tanggal Penting';

    protected string $singular = 'Tanggal penting';

    protected array $searchable = ['label'];

    protected function query(): Builder
    {
        return ImportantDate::query()->chronological();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Kegiatan', 'key' => 'label'],
            ['label' => 'Tanggal', 'value' => fn ($d) => $d->date_label, 'type' => 'muted'],
            ['label' => 'Catatan', 'key' => 'note', 'type' => 'muted'],
            ['label' => 'Sorot', 'key' => 'is_highlight', 'type' => 'bool'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'label' => ['label' => 'Nama Kegiatan', 'type' => 'text', 'required' => true, 'width' => 'full', 'help' => 'Contoh: Abstract Submission Deadline'],
            'date' => ['label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
            'end_date' => ['label' => 'Tanggal Selesai', 'type' => 'date', 'help' => 'Kosongkan jika hanya satu hari.'],
            'note' => ['label' => 'Catatan', 'type' => 'text', 'width' => 'full'],
            'sort_order' => ['label' => 'Urutan (jika tanggal sama)', 'type' => 'number', 'default' => 0],
            'is_highlight' => ['label' => 'Sorot sebagai tanggal penting utama', 'type' => 'checkbox'],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'label' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:date'],
            'note' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
