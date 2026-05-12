<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 64)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('settings')->insertOrIgnore([
            ['key' => 'business_name', 'value' => 'Jenkins Hardware Store', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'business_email', 'value' => 'owner@jenkinshardware.com', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'default_low_stock_threshold', 'value' => '5', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'daily_report_time', 'value' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'maintenance_mode', 'value' => '0', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
