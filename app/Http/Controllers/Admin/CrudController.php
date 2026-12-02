<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Dasar untuk semua modul CMS berbentuk daftar (pembicara, agenda, berita, dst).
 * Subclass cukup mendefinisikan kolom tabel, field formulir dan aturan validasi;
 * tampilan index/form dirender oleh view generik `admin.crud.*`.
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** Nama route: admin.{route}.index, admin.{route}.create, dst. */
    protected string $route;

    protected string $title;

    protected string $singular;

    protected string $uploadDir = 'misc';

    /** Kolom yang dicari lewat kotak pencarian. */
    protected array $searchable = [];

    protected int $perPage = 20;

    /** @return array<int, array{label: string, key?: string, type?: string, value?: callable, options?: array}> */
    abstract protected function columns(): array;

    /** @return array<string, array> field formulir, key = nama kolom */
    abstract protected function fields(?Model $item = null): array;

    abstract protected function rules(?Model $item = null): array;

    protected function query(): Builder
    {
        return $this->model::query()->latest('id');
    }

    protected function canDelete(Model $item): bool
    {
        return true;
    }

    /** Kesempatan terakhir mengubah data sebelum disimpan. */
    protected function prepare(array $data, ?Model $item): array
    {
        return $data;
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = $this->query();

        if ($search !== '' && $this->searchable) {
            $query->where(function ($where) use ($search) {
                foreach ($this->searchable as $column) {
                    $where->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return view('admin.crud.index', [
            'meta' => $this->meta(),
            'columns' => $this->columns(),
            'items' => $query->paginate($this->perPage)->withQueryString(),
            'search' => $search,
            'searchable' => (bool) $this->searchable,
            'deletable' => fn (Model $item) => $this->canDelete($item),
        ]);
    }

    public function create(): View
    {
        $item = new $this->model;

        return view('admin.crud.form', [
            'meta' => $this->meta(),
            'item' => $item,
            'fields' => $this->fields($item),
            'action' => route("admin.{$this->route}.store"),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new $this->model;
        $item->fill($this->payload($request, null))->save();

        return redirect()
            ->route("admin.{$this->route}.index")
            ->with('success', "{$this->singular} berhasil ditambahkan.");
    }

    public function edit(string $id): View
    {
        $item = $this->model::findOrFail($id);

        return view('admin.crud.form', [
            'meta' => $this->meta(),
            'item' => $item,
            'fields' => $this->fields($item),
            'action' => route("admin.{$this->route}.update", $item->getKey()),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $item->update($this->payload($request, $item));

        return redirect()
            ->route("admin.{$this->route}.index")
            ->with('success', "{$this->singular} berhasil diperbarui.");
    }

    public function destroy(string $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);

        if (! $this->canDelete($item)) {
            return back()->with('error', "{$this->singular} ini tidak dapat dihapus.");
        }

        foreach ($this->fields($item) as $name => $field) {
            if (($field['type'] ?? null) === 'image' && $item->{$name}) {
                Storage::disk('uploads')->delete($item->{$name});
            }
        }

        $item->delete();

        return redirect()
            ->route("admin.{$this->route}.index")
            ->with('success', "{$this->singular} berhasil dihapus.");
    }

    protected function meta(): array
    {
        return [
            'route' => $this->route,
            'title' => $this->title,
            'singular' => $this->singular,
        ];
    }

    /** Validasi request lalu terjemahkan field khusus (checkbox, gambar, angka). */
    protected function payload(Request $request, ?Model $item): array
    {
        $data = $request->validate($this->rules($item));

        foreach ($this->fields($item) as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'image') {
                unset($data[$name]);
                $old = $item?->{$name};

                if ($request->hasFile($name)) {
                    $data[$name] = $request->file($name)->store($this->uploadDir, 'uploads');
                    if ($old) {
                        Storage::disk('uploads')->delete($old);
                    }
                } elseif ($request->boolean("remove_{$name}") && $old) {
                    Storage::disk('uploads')->delete($old);
                    $data[$name] = null;
                }
            } elseif ($type === 'number' && ($data[$name] ?? null) === null && array_key_exists('default', $field)) {
                $data[$name] = $field['default'];
            }
        }

        return $this->prepare($data, $item);
    }

    protected function uniqueSlug(string $base, ?Model $item, string $column = 'slug'): string
    {
        $slug = Str::slug($base) ?: 'item';
        $candidate = $slug;
        $i = 2;

        while ($this->model::where($column, $candidate)
            ->when($item, fn ($q) => $q->whereKeyNot($item->getKey()))
            ->exists()) {
            $candidate = $slug.'-'.$i++;
        }

        return $candidate;
    }
}
