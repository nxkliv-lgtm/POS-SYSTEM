<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $settings = StoreSetting::current();

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'store_email' => ['nullable', 'email', 'max:255'],
            'store_phone' => ['nullable', 'string', 'max:50'],
            'store_address' => ['nullable', 'string', 'max:1000'],
            'currency_code' => ['required', 'string', 'size:3', 'regex:/^[A-Za-z]{3}$/'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'tax_rate' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
            'receipt_footer' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['currency_code'] = strtoupper($data['currency_code']);

        $settings = StoreSetting::query()->first() ?? new StoreSetting;
        $settings->fill($data);
        $settings->save();
        Cache::forget('store_settings.current');

        return redirect()->route('settings.edit')->with('success', 'Store settings saved.');
    }
}
