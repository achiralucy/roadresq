<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemConfiguration;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    private const KEYS = [
        'region_name' => 'Nama wilayah',
        'region_code' => 'Kode wilayah',
        'region_boundary_ref' => 'Referensi data batas wilayah',
        'map_provider' => 'Penyedia peta',
    ];

    public function edit()
    {
        $values = collect(self::KEYS)->mapWithKeys(fn ($label, $key) => [$key => SystemConfiguration::get($key)]);

        return view('admin.config', ['keys' => self::KEYS, 'values' => $values]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(collect(self::KEYS)->mapWithKeys(fn ($l, $k) => [$k => ['nullable', 'string', 'max:255']])->all());

        foreach ($data as $key => $value) {
            SystemConfiguration::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => $request->user()->id]);
        }

        return back()->with('success', 'Konfigurasi sistem disimpan.');
    }
}
