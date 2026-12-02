<?php

namespace App\Http\Controllers\Admin;

use App\Models\RegistrationFee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RegistrationFeeController extends CrudController
{
    protected string $model = RegistrationFee::class;

    protected string $route = 'registration-fees';

    protected string $title = 'Biaya Registrasi';

    protected string $singular = 'Biaya registrasi';

    protected array $searchable = ['period', 'category'];

    protected function query(): Builder
    {
        return RegistrationFee::query()->ordered();
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Periode', 'value' => fn ($f) => $f->period.($f->period_dates ? ' ('.$f->period_dates.')' : '')],
            ['label' => 'Kategori', 'key' => 'category'],
            ['label' => 'IDR', 'value' => fn ($f) => $f->price_idr_label, 'type' => 'mono'],
            ['label' => 'USD', 'value' => fn ($f) => $f->price_usd_label ?? '—', 'type' => 'mono'],
            ['label' => 'Urutan', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'key' => 'is_active', 'type' => 'bool'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            'period' => ['label' => 'Nama Periode', 'type' => 'text', 'required' => true, 'help' => 'Contoh: Early Bird. Baris dengan nama periode yang sama dikelompokkan dalam satu tabel.'],
            'period_dates' => ['label' => 'Rentang Tanggal Periode', 'type' => 'text', 'help' => 'Contoh: 1 February – 31 May 2027'],
            'category' => ['label' => 'Kategori Peserta', 'type' => 'text', 'required' => true, 'width' => 'full', 'help' => 'Contoh: Academic / Public Presenter'],
            'price_idr' => ['label' => 'Harga (IDR)', 'type' => 'number', 'required' => true, 'default' => 0],
            'price_usd' => ['label' => 'Harga (USD)', 'type' => 'number', 'help' => 'Opsional, untuk peserta internasional.'],
            'inclusions' => ['label' => 'Fasilitas Termasuk', 'type' => 'textarea', 'width' => 'full', 'help' => 'Satu fasilitas per baris. Contoh: Conference kit'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0, 'help' => 'Menentukan urutan periode dan baris di halaman registrasi.'],
            'is_active' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'period' => ['required', 'string', 'max:100'],
            'period_dates' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:150'],
            'price_idr' => ['required', 'integer', 'min:0'],
            'price_usd' => ['nullable', 'integer', 'min:0'],
            'inclusions' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
