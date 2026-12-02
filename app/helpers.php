<?php

use App\Support\Settings;
use Carbon\CarbonInterface;

if (! function_exists('setting')) {
    /** Ambil nilai pengaturan situs (dikelola dari CMS). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('upload_url')) {
    /** URL publik untuk file yang diunggah lewat CMS (disimpan di public/uploads). */
    function upload_url(?string $path): ?string
    {
        return $path ? asset('uploads/'.ltrim($path, '/')) : null;
    }
}

if (! function_exists('menu_href')) {
    /** Ubah isian URL menu ("/about", "https://...", "#") menjadi href yang valid. */
    function menu_href(?string $url): string
    {
        $url = trim((string) $url);

        if ($url === '' || $url === '#') {
            return '#';
        }

        if (preg_match('#^(https?:)?//|^mailto:|^tel:#i', $url)) {
            return $url;
        }

        return url('/'.ltrim($url, '/'));
    }
}

if (! function_exists('menu_is_active')) {
    function menu_is_active(?string $url): bool
    {
        $url = trim((string) $url);

        if ($url === '' || $url === '#' || preg_match('#^(https?:)?//|^mailto:|^tel:#i', $url)) {
            return false;
        }

        $path = trim($url, '/');

        return $path === ''
            ? request()->path() === '/'
            : request()->is($path, $path.'/*');
    }
}

if (! function_exists('format_date_range')) {
    /** "14–16 September 2027", "30 Aug – 2 Sep 2027" atau "14 September 2027". */
    function format_date_range(?CarbonInterface $start, ?CarbonInterface $end = null): string
    {
        if (! $start) {
            return '';
        }

        if (! $end || $end->isSameDay($start)) {
            return $start->format('j F Y');
        }

        if ($start->isSameMonth($end)) {
            return $start->format('j').'–'.$end->format('j F Y');
        }

        if ($start->isSameYear($end)) {
            return $start->format('j M').' – '.$end->format('j M Y');
        }

        return $start->format('j M Y').' – '.$end->format('j M Y');
    }
}

if (! function_exists('safe_color')) {
    function safe_color(?string $value, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', (string) $value) ? $value : $fallback;
    }
}

if (! function_exists('initials')) {
    function initials(?string $name): string
    {
        // Buang gelar/sapaan lebih dulu, lalu ambil huruf pertama dari dua kata nama pertama.
        $clean = preg_replace('/\b(?:Prof|Dr|Assoc|Ph\.?D|M\.?Sc|Ir|Drs|Mr|Ms|Mrs)\b\.?/iu', ' ', (string) $name);
        $words = preg_split('/[^\pL]+/u', $clean, -1, PREG_SPLIT_NO_EMPTY);

        return mb_strtoupper(mb_substr($words[0] ?? '?', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }
}
