<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitor_page_views', function (Blueprint $table) {
            $table->text('referrer')->nullable()->after('url');

            if (Schema::hasColumn('visitor_page_views', 'method')) {
                $table->dropColumn('method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('visitor_page_views', function (Blueprint $table) {
            $table->string('method', 10)->default('GET')->after('path');

            $table->dropColumn('referrer');
        });
    }
};
