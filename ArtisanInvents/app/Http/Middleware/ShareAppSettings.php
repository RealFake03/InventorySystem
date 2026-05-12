<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ShareAppSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && Schema::hasTable('settings')) {
            view()->share([
                'settingsBusinessName' => Setting::getValue('business_name', ''),
                'settingsMaintenance' => Setting::getValue('maintenance_mode', '0') === '1',
                'settingsDefaultLowStock' => max(1, (int) Setting::getValue('default_low_stock_threshold', '5')),
            ]);
        } elseif ($request->user()) {
            view()->share([
                'settingsBusinessName' => '',
                'settingsMaintenance' => false,
                'settingsDefaultLowStock' => 5,
            ]);
        }

        return $next($request);
    }
}
