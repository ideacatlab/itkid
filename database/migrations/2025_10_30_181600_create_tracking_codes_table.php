<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tracking_codes', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->longText('content'); // raw HTML/JS snippet
            $table->string('status')->index(); // 'active' | 'inactive'
            $table->string('position')->index(); // 'header' | 'footer'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking_codes');
    }
};
