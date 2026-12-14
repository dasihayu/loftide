<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('contact_form_enabled')->default(false)->after('live_support_enabled');
        });

        DB::table('site_settings')->update([
            'live_support_enabled' => false,
            'contact_form_enabled' => false,
        ]);

        Cache::forget(SiteSetting::CACHE_KEY);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('contact_form_enabled');
        });

        Cache::forget(SiteSetting::CACHE_KEY);
    }
};
