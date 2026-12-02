{{--
    Satu field formulir. Variabel: $name, $f (definisi field), $value (nilai tersimpan).
    Dipakai oleh formulir CRUD generik dan halaman Pengaturan.
--}}
@php
    $type = $f['type'] ?? 'text';
    $id = 'f_'.$name;
    $span = ($f['width'] ?? 'half') === 'full' ? 'md:col-span-2' : '';
    $disabled = (bool) ($f['disabled'] ?? false);
    $current = old($name, $value);

    if ($current instanceof \Carbon\CarbonInterface) {
        $current = $current->format($type === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d');
    }
    if ($type === 'time' && is_string($current)) {
        $current = substr($current, 0, 5);
    }
    $hasError = $errors->has($name);
    $inputClass = 'form-input'.($hasError ? ' has-error' : '');
@endphp

<div class="{{ $span }}">
    @if ($type !== 'checkbox')
        <label for="{{ $id }}" class="mb-1 block text-sm font-semibold text-slate-700">
            {{ $f['label'] }} @if (! empty($f['required']))<span class="text-red-500">*</span>@endif
        </label>
    @endif

    @switch($type)
        @case('textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="{{ $inputClass }}" @disabled($disabled)>{{ $current }}</textarea>
            @break

        @case('editor')
            <div class="editor-wrap">
                <textarea id="{{ $id }}" name="{{ $name }}" data-editor rows="10" class="{{ $inputClass }}">{{ $current }}</textarea>
            </div>
            @break

        @case('select')
            <select id="{{ $id }}" name="{{ $name }}" class="{{ $inputClass }}" @disabled($disabled)>
                @if (isset($f['placeholder']))
                    <option value="">{{ $f['placeholder'] }}</option>
                @endif
                @foreach ($f['options'] as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
                @endforeach
            </select>
            @break

        @case('checkbox')
            <input type="hidden" name="{{ $name }}" value="0">
            <label class="flex cursor-pointer items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-semibold text-slate-700">
                <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="1" class="h-4 w-4 rounded border-slate-300 accent-teal-600"
                       @checked(filter_var($current, FILTER_VALIDATE_BOOLEAN))>
                {{ $f['label'] }}
            </label>
            @break

        @case('image')
            @php $existing = is_string($value) && $value !== '' ? upload_url($value) : null; @endphp
            <div data-preview-wrap class="mb-2 flex items-center gap-4 {{ $existing ? '' : 'hidden' }}">
                <img id="prev_{{ $name }}" src="{{ $existing }}" alt="" class="h-20 max-w-48 rounded-lg border border-slate-200 bg-slate-50 object-contain p-1">
                @if ($existing)
                    <label class="flex items-center gap-2 text-xs font-semibold text-red-700">
                        <input type="checkbox" name="remove_{{ $name }}" value="1" class="h-4 w-4 rounded accent-red-600"> Hapus gambar ini
                    </label>
                @endif
            </div>
            <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/*" data-preview="prev_{{ $name }}"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
            @break

        @case('color')
            <div class="flex items-center gap-3">
                <input id="{{ $id }}" type="color" name="{{ $name }}" value="{{ $current }}" class="h-10 w-16 cursor-pointer rounded-lg border border-slate-300 bg-white p-1">
                <code class="rounded bg-slate-100 px-2 py-1 text-xs text-slate-600">{{ $current }}</code>
            </div>
            @break

        @case('password')
            <input id="{{ $id }}" type="password" name="{{ $name }}" autocomplete="new-password" class="{{ $inputClass }}">
            @break

        @default
            <input id="{{ $id }}" type="{{ $type === 'datetime' ? 'datetime-local' : $type }}" name="{{ $name }}"
                   value="{{ $current }}" class="{{ $inputClass }}" @disabled($disabled)
                   @if ($type === 'number') min="0" step="1" @endif>
    @endswitch

    @if (! empty($f['help']))
        <p class="mt-1 text-xs text-slate-500">{{ $f['help'] }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
    @enderror
</div>
