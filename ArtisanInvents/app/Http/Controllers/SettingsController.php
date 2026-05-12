<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('settings', [
            'businessName' => Setting::getValue('business_name', ''),
            'businessEmail' => Setting::getValue('business_email', ''),
            'defaultLowStockThreshold' => Setting::getValue('default_low_stock_threshold', '5'),
            'dailyReportTime' => Setting::getValue('daily_report_time', '18:00'),
            'maintenanceMode' => Setting::getValue('maintenance_mode', '0') === '1',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'business_email' => ['nullable', 'email', 'max:100'],
            'default_low_stock_threshold' => ['required', 'integer', 'min:1', 'max:9999'],
            'daily_report_time' => ['nullable', 'date_format:H:i'],
            'maintenance_mode' => ['sometimes', 'boolean'],
        ]);

        Setting::setValue('business_name', $validated['business_name']);
        Setting::setValue('business_email', $validated['business_email'] ?? '');
        Setting::setValue('default_low_stock_threshold', (string) $validated['default_low_stock_threshold']);
        Setting::setValue(
            'daily_report_time',
            isset($validated['daily_report_time']) && $validated['daily_report_time'] !== ''
                ? $validated['daily_report_time']
                : '18:00'
        );
        Setting::setValue('maintenance_mode', $request->boolean('maintenance_mode') ? '1' : '0');

        return redirect()->route('settings')->with('success', 'Settings saved successfully.');
    }
}
