<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_session_links', function (Blueprint $table) {
            $table->id();

            $table->string('source_session_id');
            $table->string('target_session_id');

            $table->string('reason', 64)->index();

            $table->string('shared_ip', 45)->nullable();
            $table->text('previous_user_agent')->nullable();
            $table->text('new_user_agent')->nullable();
            $table->unsignedTinyInteger('confidence')->default(50);
            $table->timestamps();

            $table->foreign('source_session_id')->references('id')->on('visitor_sessions')->cascadeOnDelete();
            $table->foreign('target_session_id')->references('id')->on('visitor_sessions')->cascadeOnDelete();

            $table->unique(['source_session_id', 'target_session_id', 'reason'], 'vs_links_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_session_links');
    }
};
