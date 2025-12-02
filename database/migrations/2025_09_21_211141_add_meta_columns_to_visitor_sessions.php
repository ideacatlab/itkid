<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->string('screen_resolution', 20)->nullable()->after('user_agent'); // e.g. "1920x1080"
            $table->unsignedSmallInteger('color_depth')->nullable()->after('screen_resolution'); // e.g. 24/30/32
            $table->string('language', 16)->nullable()->after('color_depth'); // e.g. "en-US"
            $table->smallInteger('timezone_offset')->nullable()->after('language'); // minutes offset from UTC
            $table->string('platform', 64)->nullable()->after('timezone_offset'); // e.g. "Win32", "Linux x86_64"
            $table->unsignedTinyInteger('hardware_concurrency')->nullable()->after('platform'); // logical cores
            $table->boolean('touch_support')->nullable()->after('hardware_concurrency');
            $table->boolean('cookies_enabled')->nullable()->after('touch_support');

            $table->string('last_referrer', 2048)->nullable()->after('cookies_enabled');

            $table->index(['language']);
            $table->index(['platform']);
            $table->index(['screen_resolution']);
        });
    }

    public function down(): void
    {
        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->dropIndex(['language']);
            $table->dropIndex(['platform']);
            $table->dropIndex(['screen_resolution']);

            $table->dropColumn([
                'screen_resolution',
                'color_depth',
                'language',
                'timezone_offset',
                'platform',
                'hardware_concurrency',
                'touch_support',
                'cookies_enabled',
                'last_referrer',
            ]);
        });
    }
};
