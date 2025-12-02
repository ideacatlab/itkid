<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_session_user_links', function (Blueprint $table) {
            $table->string('visitor_session_id');
            $table->foreign('visitor_session_id')
                ->references('id')
                ->on('visitor_sessions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['visitor_session_id', 'user_id'], 'vs_user_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_session_user_links');
    }
};
