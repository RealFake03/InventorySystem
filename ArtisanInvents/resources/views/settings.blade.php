@extends('layouts.app', ['title' => 'Settings - ArtisanGroup'])

@section('content')
    <div class="headline">
        <div>
            <h1>Settings</h1>
            <p>Business profile, inventory defaults, and system maintenance. Changes apply across the app after you save.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" style="display:grid;gap:14px;">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <article class="card">
                <h3 style="margin:0 0 14px 0;">Warehouse profile</h3>
                <div style="display:grid;gap:12px;">
                    <label style="font-weight:600;">Store name
                        <input class="form-input" name="business_name" value="{{ old('business_name', $businessName) }}" required maxlength="120">
                    </label>
                    <label style="font-weight:600;">Contact email
                        <input class="form-input" type="email" name="business_email" value="{{ old('business_email', $businessEmail) }}" maxlength="100" placeholder="owner@example.com">
                    </label>
                </div>
                <p style="margin:12px 0 0;font-size:13px;color:var(--muted);">Shown on your dashboard welcome line.</p>
            </article>

            <article class="card">
                <h3 style="margin:0 0 14px 0;">Inventory defaults</h3>
                <div style="display:grid;gap:12px;">
                    <label style="font-weight:600;">Default low stock threshold (new products)
                        <input class="form-input" type="number" name="default_low_stock_threshold" min="1" max="9999" value="{{ old('default_low_stock_threshold', $defaultLowStockThreshold) }}" required>
                    </label>
                    <label style="font-weight:600;">Daily report time (saved for future use)
                        <input class="form-input" type="time" name="daily_report_time" value="{{ old('daily_report_time', $dailyReportTime) }}">
                    </label>
                </div>
                <p style="margin:12px 0 0;font-size:13px;color:var(--muted);">Existing products keep their own thresholds; this default fills the add-product form.</p>
            </article>
        </div>

        <article class="card">
            <h3 style="margin:0 0 14px 0;">System maintenance</h3>
            <input type="hidden" name="maintenance_mode" value="0">
            <label style="display:flex;align-items:center;gap:10px;font-weight:600;cursor:pointer;">
                <input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $maintenanceMode ? '1' : '0') === '1')>
                Maintenance mode (banner for all signed-in users)
            </label>
            <p style="margin:10px 0 0;font-size:13px;color:var(--muted);">Does not block login; reminds staff that changes may be in progress.</p>
        </article>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <button type="submit" class="btn-primary">Save settings</button>
        </div>
    </form>
@endsection
