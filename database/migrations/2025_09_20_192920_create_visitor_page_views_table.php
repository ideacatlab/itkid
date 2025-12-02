<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_page_views', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_session_id', 26);
            $table->text('url');
            $table->string('path', 2048)->nullable();
            $table->string('method', 10)->default('GET');
            $table->timestamp('viewed_at')->useCurrent();

            $table->timestamps();

            $table->foreign('visitor_session_id')
                ->references('id')
                ->on('visitor_sessions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->index(['visitor_session_id', 'viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_page_views');
    }
};
