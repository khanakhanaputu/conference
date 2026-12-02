<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Akses pengaturan situs (tabel `settings`). Satu instance per request,
 * jadi seluruh pengaturan hanya diambil dengan satu query.
 */
class Settings
{
    protected ?array $cache = null;

    public function all(): array
    {
        return $this->cache ??= Setting::query()->pluck('value', 'key')->all();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        // Nilai kosong ('') sengaja dipertahankan: admin boleh mengosongkan sebuah isian.
        return $value !== null ? $value : ($default ?? SettingsSchema::default($key));
    }

    public function bool(string $key): bool
    {
        return filter_var($this->get($key, false), FILTER_VALIDATE_BOOLEAN);
    }

    public function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        $this->cache = null;
    }
}
