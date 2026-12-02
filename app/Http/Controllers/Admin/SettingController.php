<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Settings;
use App\Support\SettingsSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Settings $settings): View
    {
        return view('admin.settings', [
            'groups' => SettingsSchema::groups(),
            'values' => collect(SettingsSchema::fields())
                ->mapWithKeys(fn ($field, $key) => [$key => $settings->get($key)])
                ->all(),
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $fields = SettingsSchema::fields();

        $request->validate($this->rules($fields));

        $values = [];

        foreach ($fields as $key => $field) {
            $type = $field['type'];

            if ($type === 'image') {
                $current = $settings->get($key);

                if ($request->hasFile($key)) {
                    $values[$key] = $request->file($key)->store('settings', 'uploads');
                    if ($current) {
                        Storage::disk('uploads')->delete($current);
                    }
                } elseif ($request->boolean("remove_{$key}") && $current) {
                    Storage::disk('uploads')->delete($current);
                    $values[$key] = '';
                }
            } elseif ($type === 'checkbox') {
                $values[$key] = $request->boolean($key) ? '1' : '0';
            } else {
                $values[$key] = (string) $request->input($key, '');
            }
        }

        $settings->set($values);

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }

    private function rules(array $fields): array
    {
        $rules = [];

        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => ['nullable', 'image', 'max:5120'],
                'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'datetime' => ['nullable', 'date'],
                'email' => ['nullable', 'email', 'max:190'],
                'url' => ['nullable', 'url', 'max:500'],
                'checkbox' => ['nullable'],
                'text' => ['nullable', 'string', 'max:500'],
                'textarea' => ['nullable', 'string', 'max:3000'],
                default => ['nullable', 'string', 'max:20000'],
            };
        }

        return $rules;
    }
}
